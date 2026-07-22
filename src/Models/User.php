<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;
use PDO;

/**
 * Data access for the `utilisateur` table. All queries use prepared statements.
 */
final class User
{
    public const ROLE_USER  = 1;
    public const ROLE_STAFF = 2;
    public const ROLE_ADMIN = 3;

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT u.*, r.nom AS role
               FROM utilisateur u
               JOIN role r ON r.id = u.role_id
              WHERE u.email = :email
              LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT u.*, r.nom AS role
               FROM utilisateur u
               JOIN role r ON r.id = u.role_id
              WHERE u.id = :id
              LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $stmt = Database::connection()->prepare('SELECT 1 FROM utilisateur WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Create a user. $password is plaintext and is hashed here.
     *
     * @param array<string, mixed> $data
     */
    public static function create(array $data, int $roleId = self::ROLE_USER): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO utilisateur
                (role_id, nom, prenom, email, mot_de_passe, gsm,
                 adresse_postale, code_postal, ville, consentement_rgpd)
             VALUES
                (:role_id, :nom, :prenom, :email, :mdp, :gsm,
                 :adresse, :cp, :ville, :rgpd)'
        );
        $stmt->execute([
            'role_id' => $roleId,
            'nom'     => $data['nom'],
            'prenom'  => $data['prenom'],
            'email'   => $data['email'],
            'mdp'     => password_hash($data['password'], PASSWORD_DEFAULT),
            'gsm'     => $data['gsm'],
            'adresse' => $data['adresse_postale'] ?? null,
            'cp'      => $data['code_postal'] ?? null,
            'ville'   => $data['ville'] ?? null,
            'rgpd'    => !empty($data['consentement_rgpd']) ? 1 : 0,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public static function updateProfile(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE utilisateur
                SET nom = :nom, prenom = :prenom, gsm = :gsm,
                    adresse_postale = :adresse, code_postal = :cp, ville = :ville
              WHERE id = :id'
        );
        $stmt->execute([
            'id'      => $id,
            'nom'     => $data['nom'],
            'prenom'  => $data['prenom'],
            'gsm'     => $data['gsm'],
            'adresse' => $data['adresse_postale'] ?? null,
            'cp'      => $data['code_postal'] ?? null,
            'ville'   => $data['ville'] ?? null,
        ]);
    }

    public static function setResetToken(int $id, string $token, string $expiresAt): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE utilisateur SET reset_token = :t, reset_expires_at = :e WHERE id = :id'
        );
        $stmt->execute(['t' => hash('sha256', $token), 'e' => $expiresAt, 'id' => $id]);
    }

    public static function findByValidResetToken(string $token): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM utilisateur
              WHERE reset_token = :t AND reset_expires_at > NOW()
              LIMIT 1'
        );
        $stmt->execute(['t' => hash('sha256', $token)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function updatePassword(int $id, string $plainPassword): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE utilisateur
                SET mot_de_passe = :mdp, reset_token = NULL, reset_expires_at = NULL
              WHERE id = :id'
        );
        $stmt->execute(['mdp' => password_hash($plainPassword, PASSWORD_DEFAULT), 'id' => $id]);
    }
}
