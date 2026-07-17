<?php
/**
 * Front controller — single entry point for the application.
 * All requests are routed from here.
 */

declare(strict_types=1);

$config = require dirname(__DIR__) . '/config/bootstrap.php';

use App\Core\Router;
use App\Core\View;

$router = new Router();
require BASE_PATH . '/config/routes.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';

try {
    if (!$router->dispatch($method, $uri)) {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Page introuvable']);
    }
} catch (\Throwable $e) {
    http_response_code(500);
    if (!empty($config['app']['debug'])) {
        echo '<pre style="padding:1rem;font-family:monospace;">';
        echo View::e($e->getMessage()) . "\n\n";
        echo View::e($e->getTraceAsString());
        echo '</pre>';
    } else {
        View::render('errors/500', ['title' => 'Erreur serveur']);
    }
}
