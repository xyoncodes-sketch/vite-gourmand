<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Horaire;
use App\Models\Menu;
use App\Models\Plat;
use App\Models\Reference;

/**
 * CRUD for the catalogue (menus, dishes) and opening hours — available to
 * employees and admins.
 */
final class CatalogController
{
    private function guard(): void
    {
        Auth::requireRole(Auth::ROLE_STAFF);
    }

    /* --------------------------------------------------------------- Menus */

    public function menus(): void
    {
        $this->guard();
        View::render('catalog/menus', ['title' => 'Gestion des menus', 'menus' => Menu::allForAdmin()]);
    }

    public function menuForm(array $params = []): void
    {
        $this->guard();
        $id = isset($params['id']) ? (int) $params['id'] : null;
        $menu = $id ? Menu::findForEdit($id) : null;
        if ($id && !$menu) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Menu introuvable']);
            return;
        }
        View::render('catalog/menu_form', [
            'title'    => $id ? 'Modifier un menu' : 'Nouveau menu',
            'menu'     => $menu,
            'plats'    => Plat::all(),
            'themes'   => Reference::themes(),
            'regimes'  => Reference::regimes(),
            'errors'   => [],
        ]);
    }

    public function saveMenu(array $params = []): void
    {
        $this->guard();
        Csrf::check();
        $id = isset($params['id']) ? (int) $params['id'] : null;

        $v = new Validator($_POST);
        $v->required('titre', 'Titre')->required('description', 'Description')
          ->required('prix_par_personne', 'Prix')->required('nb_personnes_min', 'Minimum');

        if ($v->fails()) {
            View::render('catalog/menu_form', [
                'title'   => $id ? 'Modifier un menu' : 'Nouveau menu',
                'menu'    => array_merge(['id' => $id], $_POST, [
                    'plat_ids'   => array_map('intval', $_POST['plats'] ?? []),
                    'theme_ids'  => array_map('intval', $_POST['themes'] ?? []),
                    'regime_ids' => array_map('intval', $_POST['regimes'] ?? []),
                ]),
                'plats'   => Plat::all(),
                'themes'  => Reference::themes(),
                'regimes' => Reference::regimes(),
                'errors'  => $v->errors(),
            ]);
            return;
        }

        Menu::save($id, [
            'titre'             => $v->value('titre'),
            'description'       => $v->value('description'),
            'nb_personnes_min'  => max(1, (int) $_POST['nb_personnes_min']),
            'prix_par_personne' => (float) str_replace(',', '.', (string) $_POST['prix_par_personne']),
            'conditions'        => trim((string) ($_POST['conditions'] ?? '')),
            'quantite_restante' => max(0, (int) ($_POST['quantite_restante'] ?? 0)),
            'actif'             => isset($_POST['actif']) ? 1 : 0,
        ], [
            'plats'   => array_map('intval', $_POST['plats'] ?? []),
            'themes'  => array_map('intval', $_POST['themes'] ?? []),
            'regimes' => array_map('intval', $_POST['regimes'] ?? []),
        ]);

        Session::flash('success', 'Menu enregistré.');
        $this->redirect('/gestion/menus');
    }

    public function deleteMenu(array $params): void
    {
        $this->guard();
        Csrf::check();
        Menu::deactivate((int) ($params['id'] ?? 0));
        Session::flash('success', 'Menu désactivé.');
        $this->redirect('/gestion/menus');
    }

    /* --------------------------------------------------------------- Plats */

    public function plats(): void
    {
        $this->guard();
        View::render('catalog/plats', ['title' => 'Gestion des plats', 'plats' => Plat::all()]);
    }

    public function platForm(array $params = []): void
    {
        $this->guard();
        $id = isset($params['id']) ? (int) $params['id'] : null;
        $plat = $id ? Plat::find($id) : null;
        if ($id && !$plat) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Plat introuvable']);
            return;
        }
        View::render('catalog/plat_form', [
            'title'      => $id ? 'Modifier un plat' : 'Nouveau plat',
            'plat'       => $plat,
            'allergenes' => Reference::allergenes(),
            'errors'     => [],
        ]);
    }

    public function savePlat(array $params = []): void
    {
        $this->guard();
        Csrf::check();
        $id = isset($params['id']) ? (int) $params['id'] : null;

        $v = new Validator($_POST);
        $v->required('nom', 'Nom')->required('categorie', 'Catégorie');
        if ($v->fails()) {
            View::render('catalog/plat_form', [
                'title'      => $id ? 'Modifier un plat' : 'Nouveau plat',
                'plat'       => array_merge(['id' => $id], $_POST, ['allergene_ids' => array_map('intval', $_POST['allergenes'] ?? [])]),
                'allergenes' => Reference::allergenes(),
                'errors'     => $v->errors(),
            ]);
            return;
        }

        $data = ['nom' => $v->value('nom'), 'description' => trim((string) ($_POST['description'] ?? '')), 'categorie' => $_POST['categorie']];
        $allergenes = array_map('intval', $_POST['allergenes'] ?? []);
        if ($id) {
            Plat::update($id, $data, $allergenes);
        } else {
            Plat::create($data, $allergenes);
        }
        Session::flash('success', 'Plat enregistré.');
        $this->redirect('/gestion/plats');
    }

    public function deletePlat(array $params): void
    {
        $this->guard();
        Csrf::check();
        Plat::delete((int) ($params['id'] ?? 0));
        Session::flash('success', 'Plat supprimé.');
        $this->redirect('/gestion/plats');
    }

    /* ------------------------------------------------------------- Horaires */

    public function hours(): void
    {
        $this->guard();
        View::render('catalog/hours', ['title' => 'Horaires d\'ouverture', 'horaires' => Horaire::all()]);
    }

    public function saveHours(): void
    {
        $this->guard();
        Csrf::check();
        foreach (($_POST['horaire'] ?? []) as $hid => $row) {
            Horaire::update(
                (int) $hid,
                $row['ouverture'] ?? null,
                $row['fermeture'] ?? null,
                isset($row['ferme'])
            );
        }
        Session::flash('success', 'Horaires mis à jour.');
        $this->redirect('/gestion/horaires');
    }

    private function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }
}
