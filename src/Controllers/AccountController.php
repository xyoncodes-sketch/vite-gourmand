<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Avis;
use App\Models\Commande;
use App\Models\Menu;
use App\Models\User;
use App\Services\Pricing;

/**
 * Authenticated customer area: dashboard, orders (list/detail/tracking),
 * cancel & modify (within the allowed status window), profile edit, and
 * review submission.
 */
final class AccountController
{
    public function index(): void
    {
        Auth::requireLogin();
        View::render('account/index', ['title' => 'Mon compte', 'user' => Auth::user()]);
    }

    /* ------------------------------------------------------------- Orders */

    public function orders(): void
    {
        Auth::requireLogin();
        View::render('account/orders', [
            'title'  => 'Mes commandes',
            'orders' => Commande::forUser((int) Auth::user()['id']),
            'labels' => Commande::LABELS,
        ]);
    }

    public function showOrder(array $params): void
    {
        Auth::requireLogin();
        $order = $this->ownedOrder((int) ($params['id'] ?? 0));

        View::render('account/order', [
            'title'    => 'Commande n°' . $order['id'],
            'order'    => $order,
            'history'  => Commande::history((int) $order['id']),
            'labels'   => Commande::LABELS,
            'editable' => Commande::isEditableByCustomer($order),
            'canReview' => $order['statut'] === 'terminee' && !Avis::existsForCommande((int) $order['id']),
            'hasReview' => Avis::existsForCommande((int) $order['id']),
        ]);
    }

    public function cancelOrder(array $params): void
    {
        Auth::requireLogin();
        Csrf::check();
        $id = (int) ($params['id'] ?? 0);

        if (Commande::cancelByUser($id, (int) Auth::user()['id'])) {
            Session::flash('success', 'Votre commande a été annulée.');
        } else {
            Session::flash('error', 'Cette commande ne peut plus être annulée (déjà acceptée ou traitée).');
        }
        $this->redirect('/mon-compte/commandes/' . $id);
    }

    public function editOrder(array $params): void
    {
        Auth::requireLogin();
        $order = $this->ownedOrder((int) ($params['id'] ?? 0));
        if (!Commande::isEditableByCustomer($order)) {
            Session::flash('error', 'Cette commande ne peut plus être modifiée.');
            $this->redirect('/mon-compte/commandes/' . $order['id']);
        }
        View::render('account/order_edit', [
            'title'  => 'Modifier la commande n°' . $order['id'],
            'order'  => $order,
            'menu'   => Menu::findBasic((int) $order['menu_id']),
            'errors' => [],
        ]);
    }

    public function updateOrder(array $params): void
    {
        Auth::requireLogin();
        Csrf::check();
        $order = $this->ownedOrder((int) ($params['id'] ?? 0));
        $menu = Menu::findBasic((int) $order['menu_id']); // menu itself is NOT editable

        if (!Commande::isEditableByCustomer($order)) {
            Session::flash('error', 'Cette commande ne peut plus être modifiée.');
            $this->redirect('/mon-compte/commandes/' . $order['id']);
        }

        $v = new Validator($_POST);
        $v->required('adresse_livraison', 'Adresse')->required('code_postal_livraison', 'Code postal')
          ->required('ville_livraison', 'Ville')->required('date_livraison', 'Date')
          ->required('heure_livraison', 'Heure')->required('nb_personnes', 'Nombre de personnes');

        $nb = (int) ($_POST['nb_personnes'] ?? 0);
        if ($nb < (int) $menu['nb_personnes_min']) {
            $v->addError('nb_personnes', 'Minimum ' . (int) $menu['nb_personnes_min'] . ' personnes.');
        }
        $ville = trim((string) ($_POST['ville_livraison'] ?? ''));
        $distance = (float) ($_POST['distance_km'] ?? 0);
        if (strtolower($ville) !== 'bordeaux' && $distance <= 0) {
            $v->addError('distance_km', 'Indiquez la distance (km) hors Bordeaux.');
        }

        if ($v->fails()) {
            View::render('account/order_edit', [
                'title' => 'Modifier la commande n°' . $order['id'],
                'order' => array_merge($order, $_POST),
                'menu'  => $menu,
                'errors' => $v->errors(),
            ]);
            return;
        }

        $p = Pricing::compute((float) $menu['prix_par_personne'], (int) $menu['nb_personnes_min'], $nb, $ville, $distance);
        Commande::updateByUser((int) $order['id'], (int) Auth::user()['id'], array_merge($p, [
            'adresse_livraison'     => $v->value('adresse_livraison'),
            'code_postal_livraison' => $v->value('code_postal_livraison'),
            'ville_livraison'       => $ville,
            'date_livraison'        => $v->value('date_livraison'),
            'heure_livraison'       => $v->value('heure_livraison'),
        ]));

        Session::flash('success', 'Votre commande a été mise à jour.');
        $this->redirect('/mon-compte/commandes/' . $order['id']);
    }

    /* ------------------------------------------------------------ Reviews */

    public function submitReview(array $params): void
    {
        Auth::requireLogin();
        Csrf::check();
        $order = $this->ownedOrder((int) ($params['id'] ?? 0));

        if ($order['statut'] !== 'terminee' || Avis::existsForCommande((int) $order['id'])) {
            Session::flash('error', 'Vous ne pouvez pas déposer d\'avis pour cette commande.');
            $this->redirect('/mon-compte/commandes/' . $order['id']);
        }

        $note = (int) ($_POST['note'] ?? 0);
        $comment = trim((string) ($_POST['commentaire'] ?? ''));
        if ($note < 1 || $note > 5) {
            Session::flash('error', 'La note doit être comprise entre 1 et 5.');
            $this->redirect('/mon-compte/commandes/' . $order['id']);
        }

        Avis::create((int) Auth::user()['id'], (int) $order['id'], $note, $comment);
        Session::flash('success', 'Merci ! Votre avis a été soumis et sera publié après modération.');
        $this->redirect('/mon-compte/commandes/' . $order['id']);
    }

    /* ------------------------------------------------------------ Profile */

    public function profile(): void
    {
        Auth::requireLogin();
        View::render('account/profile', [
            'title'  => 'Mes informations',
            'user'   => User::findById((int) Auth::user()['id']),
            'errors' => [],
        ]);
    }

    public function updateProfile(): void
    {
        Auth::requireLogin();
        Csrf::check();

        $v = new Validator($_POST);
        $v->required('nom', 'Nom')->required('prenom', 'Prénom')
          ->required('gsm', 'Téléphone')->phone('gsm')
          ->required('adresse_postale', 'Adresse')->required('code_postal', 'Code postal')
          ->required('ville', 'Ville');

        if ($v->fails()) {
            View::render('account/profile', [
                'title'  => 'Mes informations',
                'user'   => array_merge((array) User::findById((int) Auth::user()['id']), $_POST),
                'errors' => $v->errors(),
            ]);
            return;
        }

        User::updateProfile((int) Auth::user()['id'], [
            'nom'             => $v->value('nom'),
            'prenom'          => $v->value('prenom'),
            'gsm'             => $v->value('gsm'),
            'adresse_postale' => $v->value('adresse_postale'),
            'code_postal'     => $v->value('code_postal'),
            'ville'           => $v->value('ville'),
        ]);
        // Refresh the cached session name.
        $u = Auth::user();
        $u['nom'] = $v->value('nom');
        $u['prenom'] = $v->value('prenom');
        Session::set('user', $u);

        Session::flash('success', 'Vos informations ont été mises à jour.');
        $this->redirect('/mon-compte/profil');
    }

    /* ------------------------------------------------------------ Helpers */

    /** @return array<string,mixed> Aborts (redirect/404) if not owned. */
    private function ownedOrder(int $id): array
    {
        $order = Commande::find($id);
        if (!$order || (int) $order['utilisateur_id'] !== (int) Auth::user()['id']) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Commande introuvable']);
            exit;
        }
        return $order;
    }

    private function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }
}
