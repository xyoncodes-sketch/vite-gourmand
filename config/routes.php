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
use App\Controllers\AuthController;
use App\Controllers\AccountController;
use App\Controllers\LegalController;
use App\Controllers\MenuController;
use App\Controllers\OrderController;

/** @var Router $router */

// --- Public ---
$router->get('/', [new HomeController(), 'index']);

// --- Menus (Phase 5) ---
$menu = new MenuController();
$router->get('/menus', [$menu, 'index']);
$router->get('/menus/filter', [$menu, 'filter']);   // AJAX endpoint (before /menus/{id})
$router->get('/menus/{id}', [$menu, 'show']);

// --- Authentication (Phase 4) ---
$auth = new AuthController();
$router->get('/inscription', [$auth, 'showRegister']);
$router->post('/inscription', [$auth, 'register']);
$router->get('/connexion', [$auth, 'showLogin']);
$router->post('/connexion', [$auth, 'login']);
$router->post('/deconnexion', [$auth, 'logout']);
$router->get('/mot-de-passe-oublie', [$auth, 'showForgot']);
$router->post('/mot-de-passe-oublie', [$auth, 'sendReset']);
$router->get('/reinitialiser-mot-de-passe', [$auth, 'showReset']);
$router->post('/reinitialiser-mot-de-passe', [$auth, 'resetPassword']);

// --- Ordering (Phase 6) ---
$order = new OrderController();
$router->get('/commander', [$order, 'showForm']);
$router->post('/commander/devis', [$order, 'quote']);
$router->post('/commander', [$order, 'submit']);

// --- Account / user area (Phases 4 & 7) ---
$account = new AccountController();
$router->get('/mon-compte', [$account, 'index']);
$router->get('/mon-compte/commandes', [$account, 'orders']);
$router->get('/mon-compte/commandes/{id}', [$account, 'showOrder']);
$router->post('/mon-compte/commandes/{id}/annuler', [$account, 'cancelOrder']);
$router->get('/mon-compte/commandes/{id}/modifier', [$account, 'editOrder']);
$router->post('/mon-compte/commandes/{id}/modifier', [$account, 'updateOrder']);
$router->post('/mon-compte/commandes/{id}/avis', [$account, 'submitReview']);
$router->get('/mon-compte/profil', [$account, 'profile']);
$router->post('/mon-compte/profil', [$account, 'updateProfile']);

// --- Legal / RGPD ---
$legal = new LegalController();
$router->get('/politique-confidentialite', [$legal, 'privacy']);

// --- System / diagnostics ---
$router->get('/health', [new HealthController(), 'index']);
