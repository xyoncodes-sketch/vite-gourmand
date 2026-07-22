<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Menu;
use App\Models\Reference;

final class MenuController
{
    /**
     * Menu overview page (visible to authenticated and anonymous visitors),
     * with the filter controls and an initial unfiltered list.
     */
    public function index(): void
    {
        View::render('menus/index', [
            'title'   => 'Nos menus',
            'menus'   => Menu::filter([]),
            'themes'  => Reference::themes(),
            'regimes' => Reference::regimes(),
        ]);
    }

    /**
     * AJAX endpoint: returns just the menu cards HTML for the current filters,
     * so the overview updates without a full page reload.
     */
    public function filter(): void
    {
        $menus = Menu::filter([
            'prix_min'  => $_GET['prix_min']  ?? '',
            'prix_max'  => $_GET['prix_max']  ?? '',
            'personnes' => $_GET['personnes'] ?? '',
            'theme'     => $_GET['theme']     ?? '',
            'regime'    => $_GET['regime']    ?? '',
        ]);

        header('Content-Type: text/html; charset=utf-8');
        echo View::capture('menus/_cards', ['menus' => $menus]);
    }

    /**
     * Detailed view of a single menu with all related data.
     *
     * @param array{id?:string} $params
     */
    public function show(array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $menu = Menu::findDetail($id);
        if (!$menu) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Menu introuvable']);
            return;
        }
        View::render('menus/show', [
            'title' => $menu['titre'],
            'menu'  => $menu,
        ]);
    }
}
