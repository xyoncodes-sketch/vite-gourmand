<?php
/**
 * Application bootstrap configuration.
 *
 * Loads environment variables from the project .env file (falling back to
 * .env.example so the app can still boot on a fresh checkout) and exposes a
 * small config() helper. Intentionally dependency-free so the skeleton runs
 * before `composer install`.
 */

declare(strict_types=1);

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

/**
 * Minimal .env parser. Populates $_ENV / getenv() equivalents in a static store.
 * Guarded because this file is required by several services within one request.
 */
if (!function_exists('load_env')):
function load_env(string $path): void
{
    if (!is_file($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        // Strip surrounding quotes.
        if (strlen($value) >= 2
            && (($value[0] === '"' && $value[-1] === '"')
                || ($value[0] === "'" && $value[-1] === "'"))) {
            $value = substr($value, 1, -1);
        }
        if ($key !== '' && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
        }
    }
}
endif;

// Prefer a real .env; fall back to the example so the skeleton still boots.
load_env(BASE_PATH . '/.env');
load_env(BASE_PATH . '/.env.example');

/**
 * Fetch a config value from the environment with an optional default.
 */
if (!function_exists('env')):
function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false || $value === null) {
        return $default;
    }
    return match (strtolower((string) $value)) {
        'true'  => true,
        'false' => false,
        'null'  => null,
        default => $value,
    };
}
endif;

return [
    'app' => [
        'env'   => env('APP_ENV', 'local'),
        'debug' => (bool) env('APP_DEBUG', true),
        'url'   => env('APP_URL', 'http://localhost:8000'),
        'name'  => env('APP_NAME', 'Vite & Gourmand'),
    ],
    'db' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => (int) env('DB_PORT', 3306),
        'name' => env('DB_NAME', 'vite_gourmand'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
    ],
    'mongo' => [
        'uri' => env('MONGO_URI', 'mongodb://127.0.0.1:27017'),
        'db'  => env('MONGO_DB', 'vite_gourmand_stats'),
    ],
    'mail' => [
        'host'       => env('MAIL_HOST', ''),
        'port'       => (int) env('MAIL_PORT', 2525),
        'user'       => env('MAIL_USER', ''),
        'pass'       => env('MAIL_PASS', ''),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'from_addr'  => env('MAIL_FROM_ADDRESS', 'contact@vite-gourmand.fr'),
        'from_name'  => env('MAIL_FROM_NAME', 'Vite & Gourmand'),
        'to_disk'    => (bool) env('MAIL_TO_DISK', true),
    ],
    'business' => [
        'delivery_base_fee'     => (float) env('DELIVERY_BASE_FEE', 5.00),
        'delivery_per_km'       => (float) env('DELIVERY_PER_KM', 0.59),
        'delivery_free_city'    => env('DELIVERY_FREE_CITY', 'Bordeaux'),
        'discount_extra_people' => (int) env('DISCOUNT_THRESHOLD_EXTRA_PEOPLE', 5),
        'discount_rate'         => (float) env('DISCOUNT_RATE', 0.10),
        'material_return_days'  => (int) env('MATERIAL_RETURN_DAYS', 10),
        'material_return_fee'   => (float) env('MATERIAL_RETURN_FEE', 600.00),
    ],
    'session' => [
        'name'   => env('SESSION_NAME', 'vg_session'),
        'secure' => (bool) env('SESSION_SECURE', false),
    ],
];
