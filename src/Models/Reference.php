<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

/**
 * Read access to reference tables (themes, diets, allergens) and opening hours.
 */
final class Reference
{
    /** @return array<int, array{id:int,nom:string}> */
    public static function themes(): array
    {
        return Database::connection()->query('SELECT id, nom FROM theme ORDER BY nom')->fetchAll();
    }

    /** @return array<int, array{id:int,nom:string}> */
    public static function regimes(): array
    {
        return Database::connection()->query('SELECT id, nom FROM regime ORDER BY nom')->fetchAll();
    }

    /** @return array<int, array{id:int,nom:string}> */
    public static function allergenes(): array
    {
        return Database::connection()->query('SELECT id, nom FROM allergene ORDER BY nom')->fetchAll();
    }

    /** @return array<int, array<string,mixed>> Opening hours ordered Monday→Sunday. */
    public static function horaires(): array
    {
        return Database::connection()->query(
            "SELECT jour, heure_ouverture, heure_fermeture, ferme
               FROM horaire
              ORDER BY FIELD(jour,'lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche')"
        )->fetchAll();
    }
}
