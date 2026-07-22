<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Authentication / role helpers. Role checks are performed server-side on
 * every protected route (security baseline 0.4). Roles used across the app:
 *   - 'utilisateur'    (customer)
 *   - 'employe'        (staff)
 *   - 'administrateur' (admin)
 */
final class Auth
{
    public const ROLE_USER  = 'utilisateur';
    public const ROLE_STAFF = 'employe';
    public const ROLE_ADMIN = 'administrateur';

    /** Store the authenticated user in the session. */
    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set('user', [
            'id'     => (int) $user['id'],
            'nom'    => $user['nom'] ?? '',
            'prenom' => $user['prenom'] ?? '',
            'email'  => $user['email'] ?? '',
            'role'   => $user['role'] ?? self::ROLE_USER,
        ]);
    }

    public static function logout(): void
    {
        Session::forget('user');
        Session::regenerate();
    }

    public static function user(): ?array
    {
        return Session::get('user');
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    public static function is(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    /**
     * Require authentication; redirect to login otherwise.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /connexion');
            exit;
        }
    }

    /**
     * Require one of the given roles; 403 otherwise. Admin implicitly has
     * staff capabilities (brief: "admin does everything an employee can").
     */
    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();

        $allowed = $roles;
        if (in_array(self::ROLE_STAFF, $roles, true)) {
            $allowed[] = self::ROLE_ADMIN;
        }

        if (!in_array(self::role(), $allowed, true)) {
            http_response_code(403);
            exit('Accès refusé (403).');
        }
    }
}
