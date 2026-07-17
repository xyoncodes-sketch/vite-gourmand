<?php

declare(strict_types=1);

namespace App\Core;

/**
 * CSRF token generation and verification for state-changing forms
 * (security baseline 0.4).
 */
final class Csrf
{
    private const KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::KEY];
    }

    /**
     * Hidden input to drop into every POST form.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . self::token() . '">';
    }

    public static function verify(?string $token): bool
    {
        return is_string($token)
            && !empty($_SESSION[self::KEY])
            && hash_equals($_SESSION[self::KEY], $token);
    }

    /**
     * Guard for POST controllers; aborts with 419 if the token is invalid.
     */
    public static function check(): void
    {
        if (!self::verify($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            exit('Jeton CSRF invalide ou expiré. Veuillez réessayer.');
        }
    }
}
