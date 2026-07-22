<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;
use PDO;

/**
 * Data access for orders (commande) and their status history.
 */
final class Commande
{
    public const STATUSES = [
        'en_attente', 'accepte', 'en_preparation', 'en_cours_livraison',
        'livre', 'attente_retour_materiel', 'terminee', 'annulee',
    ];

    public const LABELS = [
        'en_attente'              => 'En attente',
        'accepte'                 => 'Acceptée',
        'en_preparation'          => 'En préparation',
        'en_cours_livraison'      => 'En cours de livraison',
        'livre'                   => 'Livrée',
        'attente_retour_materiel' => 'En attente du retour de matériel',
        'terminee'                => 'Terminée',
        'annulee'                 => 'Annulée',
    ];

    /**
     * Create an order, decrement the menu stock and record the initial status,
     * all within a single transaction.
     *
     * @param array<string, mixed> $data
     * @return int New order id.
     */
    public static function create(array $data): int
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                'INSERT INTO commande
                    (utilisateur_id, menu_id, nb_personnes, adresse_livraison,
                     code_postal_livraison, ville_livraison, date_livraison, heure_livraison,
                     distance_km, prix_menu, prix_livraison, remise, prix_total, statut, pret_materiel)
                 VALUES
                    (:uid, :menu, :nb, :adresse, :cp, :ville, :date, :heure,
                     :dist, :prix_menu, :livraison, :remise, :total, :statut, :materiel)'
            );
            $stmt->execute([
                'uid'       => $data['utilisateur_id'],
                'menu'      => $data['menu_id'],
                'nb'        => $data['nb_personnes'],
                'adresse'   => $data['adresse_livraison'],
                'cp'        => $data['code_postal_livraison'],
                'ville'     => $data['ville_livraison'],
                'date'      => $data['date_livraison'],
                'heure'     => $data['heure_livraison'],
                'dist'      => $data['distance_km'],
                'prix_menu' => $data['prix_menu'],
                'livraison' => $data['prix_livraison'],
                'remise'    => $data['remise'],
                'total'     => $data['prix_total'],
                'statut'    => 'en_attente',
                'materiel'  => !empty($data['pret_materiel']) ? 1 : 0,
            ]);
            $id = (int) $db->lastInsertId();

            // Decrement stock by one booking (not below zero).
            $upd = $db->prepare(
                'UPDATE menu SET quantite_restante = GREATEST(quantite_restante - 1, 0) WHERE id = :menu'
            );
            $upd->execute(['menu' => $data['menu_id']]);

            self::addStatus($id, 'en_attente', (int) $data['utilisateur_id'], 'Commande créée par le client', $db);

            $db->commit();
            return $id;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Allowed next statuses given the current status and whether equipment was
     * lent. Drives the employee status workflow (cancellation is a separate,
     * contact-gated action).
     *
     * @return array<int,string>
     */
    public static function nextStatuses(array $order): array
    {
        $lent = (int) $order['pret_materiel'] === 1;
        return match ($order['statut']) {
            'en_attente'              => ['accepte'],
            'accepte'                 => ['en_preparation'],
            'en_preparation'          => ['en_cours_livraison'],
            'en_cours_livraison'      => ['livre'],
            'livre'                   => $lent ? ['attente_retour_materiel'] : ['terminee'],
            'attente_retour_materiel' => ['terminee'],
            default                   => [],
        };
    }

    /**
     * Apply a status change (staff/admin). Records history. Returns the order
     * row after the change, or null if the transition is not allowed.
     *
     * @return array<string,mixed>|null
     */
    public static function updateStatus(int $id, string $newStatus, int $userId, ?bool $pretMateriel, ?string $comment): ?array
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('SELECT * FROM commande WHERE id = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $order = $stmt->fetch();
            if (!$order) {
                $db->rollBack();
                return null;
            }

            // Allow the employee to record an equipment loan up to delivery.
            if ($pretMateriel !== null && in_array($order['statut'], ['accepte', 'en_preparation', 'en_cours_livraison'], true)) {
                $db->prepare('UPDATE commande SET pret_materiel = :m WHERE id = :id')
                   ->execute(['m' => $pretMateriel ? 1 : 0, 'id' => $id]);
                $order['pret_materiel'] = $pretMateriel ? 1 : 0;
            }

            if (!in_array($newStatus, self::nextStatuses($order), true)) {
                $db->rollBack();
                return null;
            }

            // Terminating a material-return step marks the material as returned.
            if ($order['statut'] === 'attente_retour_materiel' && $newStatus === 'terminee') {
                $db->prepare('UPDATE commande SET retour_materiel = 1 WHERE id = :id')->execute(['id' => $id]);
            }

            $db->prepare('UPDATE commande SET statut = :s WHERE id = :id')
               ->execute(['s' => $newStatus, 'id' => $id]);
            self::addStatus($id, $newStatus, $userId, $comment, $db);

            $db->commit();
            return self::find($id);
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Employee cancellation — requires a contact reason + method (the client
     * must be contacted first). Restores stock.
     */
    public static function staffCancel(int $id, int $userId, string $methode, string $motif): bool
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('SELECT * FROM commande WHERE id = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $order = $stmt->fetch();
            if (!$order || in_array($order['statut'], ['terminee', 'annulee'], true)) {
                $db->rollBack();
                return false;
            }
            $db->prepare(
                'UPDATE commande SET statut = "annulee", contact_methode = :meth, contact_motif = :motif WHERE id = :id'
            )->execute(['meth' => $methode, 'motif' => $motif, 'id' => $id]);
            $db->prepare('UPDATE menu SET quantite_restante = quantite_restante + 1 WHERE id = :m')
               ->execute(['m' => $order['menu_id']]);
            self::addStatus($id, 'annulee', $userId, 'Annulée par l\'équipe (' . $methode . ') : ' . $motif, $db);

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * All orders for staff, optionally filtered by status and/or client id.
     *
     * @return array<int,array<string,mixed>>
     */
    public static function allForStaff(?string $statut = null, ?int $clientId = null): array
    {
        $sql = 'SELECT c.*, m.titre AS menu_titre, u.nom, u.prenom, u.email
                  FROM commande c
                  JOIN menu m ON m.id = c.menu_id
                  JOIN utilisateur u ON u.id = c.utilisateur_id
                 WHERE 1=1';
        $params = [];
        if ($statut !== null && $statut !== '') {
            $sql .= ' AND c.statut = :statut';
            $params['statut'] = $statut;
        }
        if ($clientId !== null && $clientId > 0) {
            $sql .= ' AND c.utilisateur_id = :uid';
            $params['uid'] = $clientId;
        }
        $sql .= ' ORDER BY c.date_creation DESC';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function addStatus(int $commandeId, string $statut, ?int $userId, ?string $comment, ?PDO $db = null): void
    {
        $db ??= Database::connection();
        $stmt = $db->prepare(
            'INSERT INTO commande_statut_historique (commande_id, statut, modifie_par, commentaire)
             VALUES (:cid, :statut, :uid, :comment)'
        );
        $stmt->execute(['cid' => $commandeId, 'statut' => $statut, 'uid' => $userId, 'comment' => $comment]);
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT c.*, m.titre AS menu_titre, u.nom, u.prenom, u.email, u.gsm
               FROM commande c
               JOIN menu m ON m.id = c.menu_id
               JOIN utilisateur u ON u.id = c.utilisateur_id
              WHERE c.id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Orders for a given user (most recent first).
     *
     * @return array<int,array<string,mixed>>
     */
    public static function forUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT c.*, m.titre AS menu_titre
               FROM commande c
               JOIN menu m ON m.id = c.menu_id
              WHERE c.utilisateur_id = :uid
           ORDER BY c.date_creation DESC'
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public static function belongsTo(int $id, int $userId): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT 1 FROM commande WHERE id = :id AND utilisateur_id = :uid'
        );
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * A customer can cancel/modify only while the order is not yet accepted
     * (status still "en_attente").
     */
    public static function isEditableByCustomer(array $order): bool
    {
        return $order['statut'] === 'en_attente';
    }

    /**
     * Cancel an order on behalf of its owner. Restores stock. Returns true if
     * the cancellation was applied.
     */
    public static function cancelByUser(int $id, int $userId): bool
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                'SELECT * FROM commande WHERE id = :id AND utilisateur_id = :uid FOR UPDATE'
            );
            $stmt->execute(['id' => $id, 'uid' => $userId]);
            $order = $stmt->fetch();

            if (!$order || $order['statut'] !== 'en_attente') {
                $db->rollBack();
                return false;
            }

            $db->prepare('UPDATE commande SET statut = "annulee" WHERE id = :id')->execute(['id' => $id]);
            $db->prepare('UPDATE menu SET quantite_restante = quantite_restante + 1 WHERE id = :m')
               ->execute(['m' => $order['menu_id']]);
            self::addStatus($id, 'annulee', $userId, 'Annulée par le client', $db);

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Modify delivery details and recomputed pricing (menu is NOT editable).
     * Only while still "en_attente".
     *
     * @param array<string,mixed> $data Already-validated + priced values.
     */
    public static function updateByUser(int $id, int $userId, array $data): bool
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT statut FROM commande WHERE id = :id AND utilisateur_id = :uid');
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $statut = $stmt->fetchColumn();
        if ($statut !== 'en_attente') {
            return false;
        }

        $upd = $db->prepare(
            'UPDATE commande SET
                nb_personnes = :nb, adresse_livraison = :adresse,
                code_postal_livraison = :cp, ville_livraison = :ville,
                date_livraison = :date, heure_livraison = :heure,
                distance_km = :dist, prix_menu = :prix_menu,
                prix_livraison = :livraison, remise = :remise, prix_total = :total
             WHERE id = :id AND utilisateur_id = :uid'
        );
        $upd->execute([
            'nb'        => $data['nb_personnes'],
            'adresse'   => $data['adresse_livraison'],
            'cp'        => $data['code_postal_livraison'],
            'ville'     => $data['ville_livraison'],
            'date'      => $data['date_livraison'],
            'heure'     => $data['heure_livraison'],
            'dist'      => $data['distance_km'],
            'prix_menu' => $data['prix_menu'],
            'livraison' => $data['prix_livraison'],
            'remise'    => $data['remise'],
            'total'     => $data['prix_total'],
            'id'        => $id,
            'uid'       => $userId,
        ]);
        return true;
    }

    /** @return array<int,array<string,mixed>> */
    public static function history(int $commandeId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT statut, commentaire, date_changement
               FROM commande_statut_historique
              WHERE commande_id = :cid
           ORDER BY date_changement ASC, id ASC'
        );
        $stmt->execute(['cid' => $commandeId]);
        return $stmt->fetchAll();
    }
}
