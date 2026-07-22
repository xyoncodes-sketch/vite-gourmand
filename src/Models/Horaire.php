<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

/**
 * Opening hours CRUD (one row per weekday).
 */
final class Horaire
{
    public const DAYS = ['lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche'];

    /** @return array<int,array<string,mixed>> */
    public static function all(): array
    {
        return Database::connection()->query(
            "SELECT id, jour, heure_ouverture, heure_fermeture, ferme
               FROM horaire
              ORDER BY FIELD(jour,'lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche')"
        )->fetchAll();
    }

    public static function update(int $id, ?string $open, ?string $close, bool $ferme): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE horaire SET heure_ouverture = :o, heure_fermeture = :c, ferme = :f WHERE id = :id'
        );
        $stmt->execute([
            'o'  => $ferme ? null : ($open ?: null),
            'c'  => $ferme ? null : ($close ?: null),
            'f'  => $ferme ? 1 : 0,
            'id' => $id,
        ]);
    }
}
