<?php
/**
 * Application bootstrap: autoloading, error handling, config, session.
 * Required by the front controller and by CLI scripts (e.g. Mongo sync).
 */

declare(strict_types=1);

$config = require __DIR__ . '/config.php';

// Prefer Composer's autoloader; fall back to a minimal PSR-4 loader for the
// App\ namespace so the skeleton runs before `composer install`.
$composerAutoload = BASE_PATH . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require $composerAutoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $relative = substr($class, strlen($prefix));
        $file = BASE_PATH . '/src/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    });
}

// Error visibility follows APP_DEBUG.
$debug = (bool) ($config['app']['debug'] ?? false);
error_reporting($debug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', $debug ? '1' : '0');

\App\Core\Session::start();

return $config;
