<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\Database;

final class ContactMessage
{
    public static function create(string $titre, string $email, string $description): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO contact_message (titre, email, description) VALUES (:t, :e, :d)'
        );
        $stmt->execute(['t' => $titre, 'e' => $email, 'd' => $description]);
        return (int) Database::connection()->lastInsertId();
    }
}
