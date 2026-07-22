<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Session bootstrap with hardened cookie parameters (security baseline 0.4).
 */
final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        /** @var array{name:string,secure:bool} $cfg */
        $cfg = (require BASE_PATH . '/config/config.php')['session'];

        session_name($cfg['name']);
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'secure'   => $cfg['secure'],
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Regenerate the session id (call on privilege change, e.g. login).
     */
    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /**
     * One-shot flash message helper.
     */
    public static function flash(string $type, ?string $message = null): mixed
    {
        if ($message !== null) {
            $_SESSION['_flash'][$type][] = $message;
            return null;
        }
        $messages = $_SESSION['_flash'][$type] ?? [];
        unset($_SESSION['_flash'][$type]);
        return $messages;
    }
}
