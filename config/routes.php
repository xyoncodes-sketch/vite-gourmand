<?php
/**
 * Route table. Each phase of the build registers its routes here.
 *
 * @var \App\Core\Router $router
 */

declare(strict_types=1);

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\HealthController;

/** @var Router $router */

// --- Public (Phase 5 will extend these) ---
$router->get('/', [new HomeController(), 'index']);

// --- System / diagnostics ---
$router->get('/health', [new HealthController(), 'index']);
