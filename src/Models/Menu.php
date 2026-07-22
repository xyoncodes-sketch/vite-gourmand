<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;
use PDO;

/**
 * Data access for menus, including the dynamic filtering used by the overview
 * page (max price, price range, theme, diet/regime, min people) and the full
 * detail view with all related data.
 */
final class Menu
{
    /**
     * List active menus matching the given filters. All values are bound as
     * prepared-statement parameters (no string interpolation).
     *
     * @param array<string, mixed> $filters
     * @return array<int, array<string, mixed>>
     */
    public static function filter(array $filters = []): array
    {
        $sql = 'SELECT m.id, m.titre, m.description, m.nb_personnes_min,
                       m.prix_par_personne, m.quantite_restante, m.image,
                       GROUP_CONCAT(DISTINCT t.nom ORDER BY t.nom SEPARATOR ", ") AS themes,
                       GROUP_CONCAT(DISTINCT rg.nom ORDER BY rg.nom SEPARATOR ", ") AS regimes
                  FROM menu m
             LEFT JOIN menu_theme mt  ON mt.menu_id = m.id
             LEFT JOIN theme t        ON t.id = mt.theme_id
             LEFT JOIN menu_regime mr ON mr.menu_id = m.id
             LEFT JOIN regime rg      ON rg.id = mr.regime_id
                 WHERE m.actif = 1';

        $params = [];

        if (isset($filters['prix_max']) && $filters['prix_max'] !== '') {
            $sql .= ' AND m.prix_par_personne <= :prix_max';
            $params['prix_max'] = (float) $filters['prix_max'];
        }
        if (isset($filters['prix_min']) && $filters['prix_min'] !== '') {
            $sql .= ' AND m.prix_par_personne >= :prix_min';
            $params['prix_min'] = (float) $filters['prix_min'];
        }
        if (isset($filters['personnes']) && $filters['personnes'] !== '') {
            $sql .= ' AND m.nb_personnes_min <= :personnes';
            $params['personnes'] = (int) $filters['personnes'];
        }
        if (!empty($filters['theme'])) {
            $sql .= ' AND m.id IN (SELECT menu_id FROM menu_theme WHERE theme_id = :theme)';
            $params['theme'] = (int) $filters['theme'];
        }
        if (!empty($filters['regime'])) {
            $sql .= ' AND m.id IN (SELECT menu_id FROM menu_regime WHERE regime_id = :regime)';
            $params['regime'] = (int) $filters['regime'];
        }

        $sql .= ' GROUP BY m.id ORDER BY m.prix_par_personne ASC';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Full detail for one menu: base row + dishes (grouped by course),
     * allergens, themes, diets, and gallery images.
     *
     * @return array<string, mixed>|null
     */
    public static function findDetail(int $id): ?array
    {
        $db = Database::connection();

        $stmt = $db->prepare('SELECT * FROM menu WHERE id = :id AND actif = 1 LIMIT 1');
        $stmt->execute(['id' => $id]);
        $menu = $stmt->fetch();
        if (!$menu) {
            return null;
        }

        // Dishes with their allergens.
        $stmt = $db->prepare(
            'SELECT p.id, p.nom, p.description, p.categorie,
                    GROUP_CONCAT(DISTINCT a.nom ORDER BY a.nom SEPARATOR ", ") AS allergenes
               FROM menu_plat mp
               JOIN plat p ON p.id = mp.plat_id
          LEFT JOIN plat_allergene pa ON pa.plat_id = p.id
          LEFT JOIN allergene a ON a.id = pa.allergene_id
              WHERE mp.menu_id = :id
           GROUP BY p.id
           ORDER BY FIELD(p.categorie, "entree","plat","dessert","boisson"), p.nom'
        );
        $stmt->execute(['id' => $id]);
        $menu['plats'] = $stmt->fetchAll();

        $menu['themes']  = self::relatedNames($id, 'menu_theme', 'theme', 'theme_id');
        $menu['regimes'] = self::relatedNames($id, 'menu_regime', 'regime', 'regime_id');

        $stmt = $db->prepare('SELECT chemin, alt FROM menu_image WHERE menu_id = :id');
        $stmt->execute(['id' => $id]);
        $menu['images'] = $stmt->fetchAll();

        return $menu;
    }

    /** @return array<int, string> */
    private static function relatedNames(int $menuId, string $link, string $ref, string $fk): array
    {
        $sql = "SELECT r.nom FROM {$link} l JOIN {$ref} r ON r.id = l.{$fk} WHERE l.menu_id = :id ORDER BY r.nom";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id' => $menuId]);
        return array_map(static fn($r) => $r['nom'], $stmt->fetchAll());
    }

    /** @return array<int, array{id:int,titre:string,nb_personnes_min:int,prix_par_personne:string,quantite_restante:int}> */
    public static function findBasic(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, titre, nb_personnes_min, prix_par_personne, quantite_restante FROM menu WHERE id = :id AND actif = 1'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /* --------------------------------------------------------------- CRUD */

    /** @return array<int,array<string,mixed>> All menus (incl. inactive) for the back-office. */
    public static function allForAdmin(): array
    {
        return Database::connection()->query(
            'SELECT id, titre, prix_par_personne, nb_personnes_min, quantite_restante, actif FROM menu ORDER BY titre'
        )->fetchAll();
    }

    /** @return array<string,mixed>|null Raw row + linked ids for the edit form. */
    public static function findForEdit(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM menu WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $menu = $stmt->fetch();
        if (!$menu) {
            return null;
        }
        $menu['plat_ids']   = self::linkedIds($id, 'menu_plat', 'plat_id');
        $menu['theme_ids']  = self::linkedIds($id, 'menu_theme', 'theme_id');
        $menu['regime_ids'] = self::linkedIds($id, 'menu_regime', 'regime_id');
        return $menu;
    }

    /** @return array<int,int> */
    private static function linkedIds(int $menuId, string $table, string $col): array
    {
        $stmt = Database::connection()->prepare("SELECT {$col} FROM {$table} WHERE menu_id = :id");
        $stmt->execute(['id' => $menuId]);
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    /**
     * @param array<string,mixed> $d
     * @param array{plats:array<int,int>,themes:array<int,int>,regimes:array<int,int>} $links
     */
    public static function save(?int $id, array $d, array $links): int
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            if ($id === null) {
                $stmt = $db->prepare(
                    'INSERT INTO menu (titre, description, nb_personnes_min, prix_par_personne, conditions, quantite_restante, actif)
                     VALUES (:t, :d, :min, :prix, :cond, :stock, :actif)'
                );
                $stmt->execute([
                    't' => $d['titre'], 'd' => $d['description'], 'min' => $d['nb_personnes_min'],
                    'prix' => $d['prix_par_personne'], 'cond' => $d['conditions'] ?: null,
                    'stock' => $d['quantite_restante'], 'actif' => $d['actif'],
                ]);
                $id = (int) $db->lastInsertId();
            } else {
                $stmt = $db->prepare(
                    'UPDATE menu SET titre=:t, description=:d, nb_personnes_min=:min, prix_par_personne=:prix,
                            conditions=:cond, quantite_restante=:stock, actif=:actif WHERE id=:id'
                );
                $stmt->execute([
                    't' => $d['titre'], 'd' => $d['description'], 'min' => $d['nb_personnes_min'],
                    'prix' => $d['prix_par_personne'], 'cond' => $d['conditions'] ?: null,
                    'stock' => $d['quantite_restante'], 'actif' => $d['actif'], 'id' => $id,
                ]);
            }
            self::syncLink($db, 'menu_plat', 'plat_id', $id, $links['plats']);
            self::syncLink($db, 'menu_theme', 'theme_id', $id, $links['themes']);
            self::syncLink($db, 'menu_regime', 'regime_id', $id, $links['regimes']);
            $db->commit();
            return $id;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /** @param array<int,int> $ids */
    private static function syncLink(\PDO $db, string $table, string $col, int $menuId, array $ids): void
    {
        $db->prepare("DELETE FROM {$table} WHERE menu_id = :id")->execute(['id' => $menuId]);
        $ins = $db->prepare("INSERT INTO {$table} (menu_id, {$col}) VALUES (:m, :x)");
        foreach (array_unique($ids) as $x) {
            $ins->execute(['m' => $menuId, 'x' => (int) $x]);
        }
    }

    /** Soft-delete (deactivate) so historical orders keep their menu reference. */
    public static function deactivate(int $id): void
    {
        Database::connection()->prepare('UPDATE menu SET actif = 0 WHERE id = :id')->execute(['id' => $id]);
    }
}
