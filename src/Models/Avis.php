<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

/**
 * Reviews (avis) — note 1..5 + comment, with a moderation status.
 */
final class Avis
{
    /** Reviews awaiting moderation. @return array<int,array<string,mixed>> */
    public static function pending(): array
    {
        return Database::connection()->query(
            'SELECT a.id, a.note, a.commentaire, a.date_creation, a.commande_id, u.prenom, u.nom
               FROM avis a JOIN utilisateur u ON u.id = a.utilisateur_id
              WHERE a.statut = "en_attente"
           ORDER BY a.date_creation ASC'
        )->fetchAll();
    }

    public static function moderate(int $id, string $statut): void
    {
        if (!in_array($statut, ['valide', 'refuse'], true)) {
            return;
        }
        $stmt = Database::connection()->prepare('UPDATE avis SET statut = :s WHERE id = :id');
        $stmt->execute(['s' => $statut, 'id' => $id]);
    }

    public static function existsForCommande(int $commandeId): bool
    {
        $stmt = Database::connection()->prepare('SELECT 1 FROM avis WHERE commande_id = :c');
        $stmt->execute(['c' => $commandeId]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Create a pending review (moderation) tied to a completed order.
     */
    public static function create(int $userId, int $commandeId, int $note, string $commentaire): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO avis (utilisateur_id, commande_id, note, commentaire, statut)
             VALUES (:uid, :cid, :note, :comment, "en_attente")'
        );
        $stmt->execute([
            'uid'     => $userId,
            'cid'     => $commandeId,
            'note'    => $note,
            'comment' => $commentaire,
        ]);
    }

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
