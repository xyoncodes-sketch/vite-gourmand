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

    /* ----------------------------------------------------- Admin: employees */

    /**
     * Create an employee account (role "employe"). Admin accounts can NOT be
     * created from the application (enforced by hard-coding ROLE_STAFF here).
     */
    public static function createEmployee(string $nom, string $prenom, string $email, string $password, string $gsm): int
    {
        return self::create([
            'nom' => $nom, 'prenom' => $prenom, 'email' => $email,
            'password' => $password, 'gsm' => $gsm, 'consentement_rgpd' => true,
        ], self::ROLE_STAFF);
    }

    /** @return array<int,array<string,mixed>> */
    public static function employees(): array
    {
        return Database::connection()->query(
            'SELECT id, nom, prenom, email, gsm, actif, date_creation
               FROM utilisateur WHERE role_id = ' . self::ROLE_STAFF . '
           ORDER BY date_creation DESC'
        )->fetchAll();
    }

    public static function setActive(int $id, bool $active): void
    {
        // Only employees can be toggled (never an admin), for safety.
        $stmt = Database::connection()->prepare(
            'UPDATE utilisateur SET actif = :a WHERE id = :id AND role_id = ' . self::ROLE_STAFF
        );
        $stmt->execute(['a' => $active ? 1 : 0, 'id' => $id]);
    }
}
