<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Commande;
use App\Models\Menu;
use App\Models\User;
use App\Services\Emails;
use App\Services\Mailer;
use App\Services\OrderAnalytics;
use App\Services\Pricing;

final class OrderController
{
    /** GET /commander?menu=ID — order form, pre-positioned on the chosen menu. */
    public function showForm(): void
    {
        Auth::requireRole(Auth::ROLE_USER);

        $menuId = (int) ($_GET['menu'] ?? 0);
        $menu = Menu::findBasic($menuId);
        if (!$menu) {
            Session::flash('error', 'Menu introuvable ou indisponible.');
            $this->redirect('/menus');
        }

        View::render('order/form', [
            'title'  => 'Commander — ' . $menu['titre'],
            'menu'   => $menu,
            'user'   => User::findById((int) Auth::user()['id']),
            'old'    => [],
            'errors' => [],
        ]);
    }

    /**
     * POST /commander/devis — AJAX: returns the JSON price breakdown so the
     * customer sees the itemised price live, before validating.
     */
    public function quote(): void
    {
        Auth::requireRole(Auth::ROLE_USER);
        header('Content-Type: application/json; charset=utf-8');

        $menu = Menu::findBasic((int) ($_POST['menu_id'] ?? 0));
        if (!$menu) {
            http_response_code(404);
            echo json_encode(['error' => 'Menu introuvable']);
            return;
        }

        $breakdown = Pricing::compute(
            (float) $menu['prix_par_personne'],
            (int) $menu['nb_personnes_min'],
            (int) ($_POST['nb_personnes'] ?? 0),
            (string) ($_POST['ville_livraison'] ?? ''),
            (float) ($_POST['distance_km'] ?? 0)
        );
        echo json_encode($breakdown, JSON_UNESCAPED_UNICODE);
    }

    /** POST /commander — validate, persist, decrement stock, Mongo event, email. */
    public function submit(): void
    {
        Auth::requireRole(Auth::ROLE_USER);
        Csrf::check();

        $menu = Menu::findBasic((int) ($_POST['menu_id'] ?? 0));
        if (!$menu) {
            Session::flash('error', 'Menu introuvable ou indisponible.');
            $this->redirect('/menus');
        }

        $v = new Validator($_POST);
        $v->required('adresse_livraison', 'Adresse de livraison')
          ->required('code_postal_livraison', 'Code postal')
          ->required('ville_livraison', 'Ville')
          ->required('date_livraison', 'Date de livraison')
          ->required('heure_livraison', 'Heure de livraison')
          ->required('nb_personnes', 'Nombre de personnes');

        $nb = (int) ($_POST['nb_personnes'] ?? 0);
        if ($nb < (int) $menu['nb_personnes_min']) {
            $v->addError('nb_personnes', 'Le nombre de personnes doit être au moins ' . (int) $menu['nb_personnes_min'] . '.');
        }

        $ville = trim((string) ($_POST['ville_livraison'] ?? ''));
        $outsideBordeaux = strtolower($ville) !== 'bordeaux' && $ville !== '';
        $distance = (float) ($_POST['distance_km'] ?? 0);
        if ($outsideBordeaux && $distance <= 0) {
            $v->addError('distance_km', 'Indiquez la distance (km) pour une livraison hors de Bordeaux.');
        }

        $date = (string) ($_POST['date_livraison'] ?? '');
        if ($date !== '' && $date < date('Y-m-d')) {
            $v->addError('date_livraison', 'La date de livraison ne peut pas être dans le passé.');
        }

        if ((int) $menu['quantite_restante'] <= 0) {
            $v->addError('nb_personnes', 'Ce menu n\'est plus disponible.');
        }

        if ($v->fails()) {
            View::render('order/form', [
                'title'  => 'Commander — ' . $menu['titre'],
                'menu'   => $menu,
                'user'   => User::findById((int) Auth::user()['id']),
                'old'    => $_POST,
                'errors' => $v->errors(),
            ]);
            return;
        }

        // Authoritative price computed server-side (never trust the client).
        $p = Pricing::compute(
            (float) $menu['prix_par_personne'],
            (int) $menu['nb_personnes_min'],
            $nb,
            $ville,
            $distance
        );

        $userId = (int) Auth::user()['id'];
        $orderId = Commande::create([
            'utilisateur_id'        => $userId,
            'menu_id'               => (int) $menu['id'],
            'nb_personnes'          => $p['nb_personnes'],
            'adresse_livraison'     => $v->value('adresse_livraison'),
            'code_postal_livraison' => $v->value('code_postal_livraison'),
            'ville_livraison'       => $ville,
            'date_livraison'        => $date,
            'heure_livraison'       => $v->value('heure_livraison'),
            'distance_km'           => $p['distance_km'],
            'prix_menu'             => $p['prix_menu'],
            'prix_livraison'        => $p['prix_livraison'],
            'remise'                => $p['remise'],
            'prix_total'            => $p['prix_total'],
        ]);

        // NoSQL analytics event (best-effort).
        OrderAnalytics::record('created', [
            'order_id'     => $orderId,
            'menu_id'      => (int) $menu['id'],
            'menu_titre'   => $menu['titre'],
            'statut'       => 'en_attente',
            'nb_personnes' => $p['nb_personnes'],
            'montant'      => $p['prix_total'],
        ]);

        // Confirmation email.
        $user = Auth::user();
        [$subject, $body] = Emails::orderConfirmation($user['prenom'], $orderId, $menu['titre'], $p['prix_total']);
        Mailer::send($user['email'], $user['prenom'], $subject, $body);

        Session::flash('success', 'Votre commande n°' . $orderId . ' a bien été enregistrée. Un e-mail de confirmation vous a été envoyé.');
        $this->redirect('/mon-compte/commandes/' . $orderId);
    }

    private function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }
}
