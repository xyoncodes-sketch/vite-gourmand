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
use App\Controllers\EmployeeController;
use App\Controllers\CatalogController;
use App\Controllers\AdminController;
use App\Controllers\ContactController;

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

// --- Employee area (Phase 8) — admin allowed too ---
$emp = new EmployeeController();
$router->get('/employe', [$emp, 'dashboard']);
$router->get('/employe/commandes', [$emp, 'orders']);
$router->get('/employe/commandes/{id}', [$emp, 'showOrder']);
$router->post('/employe/commandes/{id}/statut', [$emp, 'updateStatus']);
$router->post('/employe/commandes/{id}/annuler', [$emp, 'cancelOrder']);
$router->get('/employe/avis', [$emp, 'reviews']);
$router->post('/employe/avis/{id}/moderer', [$emp, 'moderateReview']);

// --- Catalogue CRUD (Phase 8) — menus, plats, horaires ---
$cat = new CatalogController();
$router->get('/gestion/menus', [$cat, 'menus']);
$router->get('/gestion/menus/nouveau', [$cat, 'menuForm']);
$router->post('/gestion/menus/nouveau', [$cat, 'saveMenu']);
$router->get('/gestion/menus/{id}/modifier', [$cat, 'menuForm']);
$router->post('/gestion/menus/{id}/modifier', [$cat, 'saveMenu']);
$router->post('/gestion/menus/{id}/supprimer', [$cat, 'deleteMenu']);
$router->get('/gestion/plats', [$cat, 'plats']);
$router->get('/gestion/plats/nouveau', [$cat, 'platForm']);
$router->post('/gestion/plats/nouveau', [$cat, 'savePlat']);
$router->get('/gestion/plats/{id}/modifier', [$cat, 'platForm']);
$router->post('/gestion/plats/{id}/modifier', [$cat, 'savePlat']);
$router->post('/gestion/plats/{id}/supprimer', [$cat, 'deletePlat']);
$router->get('/gestion/horaires', [$cat, 'hours']);
$router->post('/gestion/horaires', [$cat, 'saveHours']);

// --- Admin area (Phase 9) — admin only ---
$admin = new AdminController();
$router->get('/admin', [$admin, 'dashboard']);
$router->get('/admin/employes', [$admin, 'employees']);
$router->post('/admin/employes/nouveau', [$admin, 'createEmployee']);
$router->post('/admin/employes/{id}/statut', [$admin, 'toggleEmployee']);

// --- Contact (Phase 10) ---
$contact = new ContactController();
$router->get('/contact', [$contact, 'show']);
$router->post('/contact', [$contact, 'submit']);

// --- Legal / RGPD ---
$legal = new LegalController();
$router->get('/politique-confidentialite', [$legal, 'privacy']);
$router->get('/mentions-legales', [$legal, 'mentions']);
$router->get('/cgv', [$legal, 'cgv']);

// --- System / diagnostics ---
$router->get('/health', [new HealthController(), 'index']);
