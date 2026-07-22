<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

/**
 * Reviews (avis) — note 1..5 + comment, with a moderation status.
 */
final class Avis
{
    /**
     * Validated reviews shown on the home page.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function validated(int $limit = 6): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT a.note, a.commentaire, a.date_creation, u.prenom
               FROM avis a
               JOIN utilisateur u ON u.id = a.utilisateur_id
              WHERE a.statut = "valide"
           ORDER BY a.date_creation DESC
              LIMIT :lim'
        );
        $stmt->bindValue('lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
