<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

/**
 * Data access + CRUD for dishes (plat) and their allergens.
 */
final class Plat
{
    /** @return array<int,array<string,mixed>> */
    public static function all(): array
    {
        return Database::connection()->query(
            'SELECT p.id, p.nom, p.categorie,
                    GROUP_CONCAT(a.nom ORDER BY a.nom SEPARATOR ", ") AS allergenes
               FROM plat p
          LEFT JOIN plat_allergene pa ON pa.plat_id = p.id
          LEFT JOIN allergene a ON a.id = pa.allergene_id
           GROUP BY p.id
           ORDER BY FIELD(p.categorie,"entree","plat","dessert","boisson"), p.nom'
        )->fetchAll();
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM plat WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $p = $stmt->fetch();
        if (!$p) {
            return null;
        }
        $stmt = Database::connection()->prepare('SELECT allergene_id FROM plat_allergene WHERE plat_id = :id');
        $stmt->execute(['id' => $id]);
        $p['allergene_ids'] = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
        return $p;
    }

    /** @param array<string,mixed> $data @param array<int,int> $allergenes */
    public static function create(array $data, array $allergenes): int
    {
        $db = Database::connection();
        $stmt = $db->prepare(
            'INSERT INTO plat (nom, description, categorie) VALUES (:nom, :desc, :cat)'
        );
        $stmt->execute(['nom' => $data['nom'], 'desc' => $data['description'] ?: null, 'cat' => $data['categorie']]);
        $id = (int) $db->lastInsertId();
        self::syncAllergenes($id, $allergenes);
        return $id;
    }

    /** @param array<string,mixed> $data @param array<int,int> $allergenes */
    public static function update(int $id, array $data, array $allergenes): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE plat SET nom = :nom, description = :desc, categorie = :cat WHERE id = :id'
        );
        $stmt->execute(['nom' => $data['nom'], 'desc' => $data['description'] ?: null, 'cat' => $data['categorie'], 'id' => $id]);
        self::syncAllergenes($id, $allergenes);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM plat WHERE id = :id')->execute(['id' => $id]);
    }

    /** @param array<int,int> $allergenes */
    private static function syncAllergenes(int $platId, array $allergenes): void
    {
        $db = Database::connection();
        $db->prepare('DELETE FROM plat_allergene WHERE plat_id = :id')->execute(['id' => $platId]);
        $ins = $db->prepare('INSERT INTO plat_allergene (plat_id, allergene_id) VALUES (:p, :a)');
        foreach (array_unique($allergenes) as $aid) {
            $ins->execute(['p' => $platId, 'a' => (int) $aid]);
        }
    }
}
