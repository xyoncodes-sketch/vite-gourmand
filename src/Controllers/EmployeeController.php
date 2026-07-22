<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\Avis;
use App\Models\Commande;
use App\Services\Emails;
use App\Services\Mailer;
use App\Services\OrderAnalytics;

/**
 * Employee (and admin) operational back-office: order management, the status
 * workflow with its side effects, contact-gated cancellation, and review
 * moderation.
 */
final class EmployeeController
{
    private function guard(): void
    {
        Auth::requireRole(Auth::ROLE_STAFF); // admin is implicitly allowed
    }

    public function dashboard(): void
    {
        $this->guard();
        View::render('employe/dashboard', [
            'title'   => 'Espace employé',
            'pending' => count(Avis::pending()),
        ]);
    }

    /* -------------------------------------------------------------- Orders */

    public function orders(): void
    {
        $this->guard();
        $statut = $_GET['statut'] ?? '';
        $client = (int) ($_GET['client'] ?? 0);
        View::render('employe/orders', [
            'title'   => 'Gestion des commandes',
            'orders'  => Commande::allForStaff($statut ?: null, $client ?: null),
            'labels'  => Commande::LABELS,
            'statuts' => Commande::LABELS,
            'fStatut' => $statut,
            'fClient' => $client,
        ]);
    }

    public function showOrder(array $params): void
    {
        $this->guard();
        $order = Commande::find((int) ($params['id'] ?? 0));
        if (!$order) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Commande introuvable']);
            return;
        }
        View::render('employe/order', [
            'title'   => 'Commande n°' . $order['id'],
            'order'   => $order,
            'history' => Commande::history((int) $order['id']),
            'labels'  => Commande::LABELS,
            'next'    => Commande::nextStatuses($order),
        ]);
    }

    public function updateStatus(array $params): void
    {
        $this->guard();
        Csrf::check();
        $id = (int) ($params['id'] ?? 0);
        $newStatus = (string) ($_POST['statut'] ?? '');
        $pret = array_key_exists('pret_materiel', $_POST) ? ((string) $_POST['pret_materiel'] === '1') : null;

        $order = Commande::updateStatus($id, $newStatus, (int) Auth::user()['id'], $pret, $_POST['commentaire'] ?? null);
        if (!$order) {
            Session::flash('error', 'Transition de statut non autorisée.');
            $this->redirect('/employe/commandes/' . $id);
        }

        // Side effects ---------------------------------------------------
        if ($newStatus === 'attente_retour_materiel') {
            $cfg = (require BASE_PATH . '/config/config.php')['business'];
            [$s, $b] = Emails::materialReturn($order['prenom'], (int) $order['id'], (int) $cfg['material_return_days'], (float) $cfg['material_return_fee']);
            Mailer::send($order['email'], $order['prenom'], $s, $b);
            Session::flash('info', 'Le client a été informé par e-mail du retour de matériel.');
        }
        if ($newStatus === 'terminee') {
            [$s, $b] = Emails::reviewInvite($order['prenom'], (int) $order['id']);
            Mailer::send($order['email'], $order['prenom'], $s, $b);
            OrderAnalytics::record('completed', [
                'order_id'     => (int) $order['id'],
                'menu_id'      => (int) $order['menu_id'],
                'menu_titre'   => $order['menu_titre'],
                'statut'       => 'terminee',
                'nb_personnes' => (int) $order['nb_personnes'],
                'montant'      => (float) $order['prix_total'],
            ]);
        }

        Session::flash('success', 'Statut mis à jour : ' . (Commande::LABELS[$newStatus] ?? $newStatus) . '.');
        $this->redirect('/employe/commandes/' . $id);
    }

    public function cancelOrder(array $params): void
    {
        $this->guard();
        Csrf::check();
        $id = (int) ($params['id'] ?? 0);

        $methode = (string) ($_POST['contact_methode'] ?? '');
        $motif = trim((string) ($_POST['contact_motif'] ?? ''));
        if (!in_array($methode, ['gsm', 'email'], true) || $motif === '') {
            Session::flash('error', 'Vous devez indiquer la méthode de contact et le motif avant d\'annuler.');
            $this->redirect('/employe/commandes/' . $id);
        }

        if (Commande::staffCancel($id, (int) Auth::user()['id'], $methode, $motif)) {
            Session::flash('success', 'Commande annulée (après contact du client).');
        } else {
            Session::flash('error', 'Cette commande ne peut pas être annulée.');
        }
        $this->redirect('/employe/commandes/' . $id);
    }

    /* --------------------------------------------------------- Moderation */

    public function reviews(): void
    {
        $this->guard();
        View::render('employe/reviews', [
            'title'  => 'Modération des avis',
            'avis'   => Avis::pending(),
        ]);
    }

    public function moderateReview(array $params): void
    {
        $this->guard();
        Csrf::check();
        $id = (int) ($params['id'] ?? 0);
        $decision = (string) ($_POST['decision'] ?? '');
        $statut = $decision === 'valider' ? 'valide' : ($decision === 'refuser' ? 'refuse' : '');
        if ($statut === '') {
            Session::flash('error', 'Décision invalide.');
        } else {
            Avis::moderate($id, $statut);
            Session::flash('success', $statut === 'valide' ? 'Avis validé et publié.' : 'Avis refusé.');
        }
        $this->redirect('/employe/avis');
    }

    private function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }
}
