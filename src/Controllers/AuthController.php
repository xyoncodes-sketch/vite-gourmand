<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Throttle;
use App\Core\Validator;
use App\Core\View;
use App\Models\User;
use App\Services\Emails;
use App\Services\Mailer;

final class AuthController
{
    /* ---------------------------------------------------------------- Register */

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect('/mon-compte');
        }
        View::render('auth/register', ['title' => 'Inscription', 'old' => [], 'errors' => []]);
    }

    public function register(): void
    {
        Csrf::check();

        $v = new Validator($_POST);
        $v->required('nom', 'Nom')->maxLength('nom', 100, 'Nom')
          ->required('prenom', 'Prénom')->maxLength('prenom', 100, 'Prénom')
          ->required('email', 'E-mail')->email('email')
          ->required('gsm', 'Téléphone')->phone('gsm')
          ->required('password', 'Mot de passe')->password('password')
          ->matches('password', 'password_confirm', 'mot de passe')
          ->required('adresse_postale', 'Adresse')
          ->required('code_postal', 'Code postal')
          ->required('ville', 'Ville')
          ->accepted('consentement_rgpd',
              'Vous devez accepter la politique de confidentialité pour créer un compte.');

        $email = strtolower($v->value('email'));
        if (!$v->fails() && User::emailExists($email)) {
            $v->addError('email', 'Un compte existe déjà avec cette adresse e-mail.');
        }

        if ($v->fails()) {
            View::render('auth/register', [
                'title'  => 'Inscription',
                'old'    => $_POST,
                'errors' => $v->errors(),
            ]);
            return;
        }

        $id = User::create([
            'nom'               => $v->value('nom'),
            'prenom'            => $v->value('prenom'),
            'email'             => $email,
            'password'          => (string) $_POST['password'],
            'gsm'               => $v->value('gsm'),
            'adresse_postale'   => $v->value('adresse_postale'),
            'code_postal'       => $v->value('code_postal'),
            'ville'             => $v->value('ville'),
            'consentement_rgpd' => true,
        ]);

        [$subject, $body] = Emails::welcome($v->value('prenom'));
        Mailer::send($email, $v->value('prenom'), $subject, $body);

        $user = User::findById($id);
        Auth::login($user);
        Session::flash('success', 'Votre compte a été créé. Bienvenue !');
        $this->redirect('/mon-compte');
    }

    /* ------------------------------------------------------------------- Login */

    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/mon-compte');
        }
        View::render('auth/login', ['title' => 'Connexion', 'old' => [], 'errors' => []]);
    }

    public function login(): void
    {
        Csrf::check();

        $key = 'login:' . ($_SERVER['REMOTE_ADDR'] ?? 'cli');
        if (!Throttle::attempt($key, 5, 900)) {
            $min = (int) ceil(Throttle::retryAfter($key) / 60);
            View::render('auth/login', [
                'title'  => 'Connexion',
                'old'    => $_POST,
                'errors' => ['email' => "Trop de tentatives. Réessayez dans {$min} minute(s)."],
            ]);
            return;
        }

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $user = User::findByEmail($email);

        // Constant-ish behaviour: always run a verify to reduce user enumeration.
        $hash = $user['mot_de_passe'] ?? '$2y$10$usesomesillystringforsalt0000000000000000000000000000';
        if ($user && (int) $user['actif'] === 1 && password_verify($password, $hash)) {
            Throttle::clear($key);
            Auth::login($user);
            Session::flash('success', 'Connexion réussie.');
            $this->redirect($this->homeForRole($user['role']));
        }

        $msg = ($user && (int) $user['actif'] === 0)
            ? 'Ce compte a été désactivé. Contactez l\'administrateur.'
            : 'Identifiants incorrects.';
        View::render('auth/login', [
            'title'  => 'Connexion',
            'old'    => ['email' => $email],
            'errors' => ['email' => $msg],
        ]);
    }

    public function logout(): void
    {
        Csrf::check();
        Auth::logout();
        Session::flash('success', 'Vous avez été déconnecté.');
        $this->redirect('/');
    }

    /* ---------------------------------------------------------- Password reset */

    public function showForgot(): void
    {
        View::render('auth/forgot', ['title' => 'Mot de passe oublié', 'errors' => [], 'sent' => false]);
    }

    public function sendReset(): void
    {
        Csrf::check();

        $key = 'reset:' . ($_SERVER['REMOTE_ADDR'] ?? 'cli');
        Throttle::attempt($key, 5, 900);

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $user = User::findByEmail($email);
        if ($user && (int) $user['actif'] === 1) {
            $token = bin2hex(random_bytes(32));
            User::setResetToken((int) $user['id'], $token, date('Y-m-d H:i:s', time() + 3600));
            $link = rtrim($this->appUrl(), '/') . '/reinitialiser-mot-de-passe?token=' . $token;
            [$subject, $body] = Emails::passwordReset($user['prenom'], $link);
            Mailer::send($email, $user['prenom'], $subject, $body);
        }

        // Always show the same message (no user enumeration).
        View::render('auth/forgot', ['title' => 'Mot de passe oublié', 'errors' => [], 'sent' => true]);
    }

    public function showReset(array $params = []): void
    {
        $token = (string) ($_GET['token'] ?? '');
        $user = $token !== '' ? User::findByValidResetToken($token) : null;
        if (!$user) {
            View::render('auth/reset', [
                'title'   => 'Réinitialisation',
                'invalid' => true,
                'token'   => '',
                'errors'  => [],
            ]);
            return;
        }
        View::render('auth/reset', [
            'title'   => 'Réinitialisation',
            'invalid' => false,
            'token'   => $token,
            'errors'  => [],
        ]);
    }

    public function resetPassword(): void
    {
        Csrf::check();

        $token = (string) ($_POST['token'] ?? '');
        $user = $token !== '' ? User::findByValidResetToken($token) : null;
        if (!$user) {
            View::render('auth/reset', [
                'title' => 'Réinitialisation', 'invalid' => true, 'token' => '', 'errors' => [],
            ]);
            return;
        }

        $v = new Validator($_POST);
        $v->required('password', 'Mot de passe')->password('password')
          ->matches('password', 'password_confirm', 'mot de passe');

        if ($v->fails()) {
            View::render('auth/reset', [
                'title'   => 'Réinitialisation',
                'invalid' => false,
                'token'   => $token,
                'errors'  => $v->errors(),
            ]);
            return;
        }

        User::updatePassword((int) $user['id'], (string) $_POST['password']);
        Session::flash('success', 'Votre mot de passe a été mis à jour. Vous pouvez vous connecter.');
        $this->redirect('/connexion');
    }

    /* ----------------------------------------------------------------- Helpers */

    private function homeForRole(string $role): string
    {
        return match ($role) {
            Auth::ROLE_ADMIN => '/admin',
            Auth::ROLE_STAFF => '/employe',
            default          => '/mon-compte',
        };
    }

    private function appUrl(): string
    {
        return (require BASE_PATH . '/config/config.php')['app']['url'];
    }

    private function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }
}
