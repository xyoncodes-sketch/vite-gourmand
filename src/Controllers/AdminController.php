<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Menu;
use App\Models\User;
use App\Services\Emails;
use App\Services\Mailer;
use App\Services\OrderAnalytics;

/**
 * Administration area (admin only). Includes the NoSQL-backed statistics
 * required by the brief and employee-account management.
 */
final class AdminController
{
    private function guard(): void
    {
        Auth::requireRole(Auth::ROLE_ADMIN);
    }

    /**
     * Dashboard with the statistics computed from MongoDB:
     *  - number of orders per menu (bar chart),
     *  - revenue per menu, filterable by menu and time period.
     */
    public function dashboard(): void
    {
        $this->guard();

        $menuId = (int) ($_GET['menu'] ?? 0) ?: null;
        $from = trim((string) ($_GET['from'] ?? '')) ?: null;
        $to   = trim((string) ($_GET['to'] ?? '')) ?: null;

        $ordersPerMenu = OrderAnalytics::ordersPerMenu();
        $revenue = OrderAnalytics::revenuePerMenu($menuId, $from, $to);

        View::render('admin/dashboard', [
            'title'         => 'Tableau de bord',
            'ordersPerMenu' => $ordersPerMenu,
            'revenue'       => $revenue,
            'revenueTotal'  => array_sum(array_map(static fn($r) => $r['revenue'], $revenue)),
            'menus'         => Menu::allForAdmin(),
            'fMenu'         => $menuId,
            'fFrom'         => $from,
            'fTo'           => $to,
        ]);
    }

    /* ----------------------------------------------------------- Employees */

    public function employees(): void
    {
        $this->guard();
        View::render('admin/employees', [
            'title'     => 'Gestion des employés',
            'employees' => User::employees(),
            'errors'    => [],
            'old'       => [],
        ]);
    }

    public function createEmployee(): void
    {
        $this->guard();
        Csrf::check();

        $v = new Validator($_POST);
        $v->required('nom', 'Nom')->required('prenom', 'Prénom')
          ->required('email', 'E-mail')->email('email')
          ->required('gsm', 'Téléphone')->phone('gsm')
          ->required('password', 'Mot de passe')->password('password');

        $email = strtolower($v->value('email'));
        if (!$v->fails() && User::emailExists($email)) {
            $v->addError('email', 'Un compte existe déjà avec cette adresse.');
        }

        if ($v->fails()) {
            View::render('admin/employees', [
                'title'     => 'Gestion des employés',
                'employees' => User::employees(),
                'errors'    => $v->errors(),
                'old'       => $_POST,
            ]);
            return;
        }

        User::createEmployee($v->value('nom'), $v->value('prenom'), $email, (string) $_POST['password'], $v->value('gsm'));

        // The account-creation email must NOT contain the password (brief).
        [$subject, $body] = Emails::employeeAccountCreated($email);
        Mailer::send($email, $v->value('prenom'), $subject, $body);

        Session::flash('success', 'Compte employé créé. Un e-mail (sans mot de passe) a été envoyé à l\'employé.');
        $this->redirect('/admin/employes');
    }

    public function toggleEmployee(array $params): void
    {
        $this->guard();
        Csrf::check();
        $id = (int) ($params['id'] ?? 0);
        $active = (string) ($_POST['active'] ?? '') === '1';
        User::setActive($id, $active);
        Session::flash('success', $active ? 'Compte réactivé.' : 'Compte désactivé.');
        $this->redirect('/admin/employes');
    }

    private function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }
}
