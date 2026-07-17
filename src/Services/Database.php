<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use PDOException;

/**
 * PDO connection service (singleton) for the relational database.
 *
 * All application SQL must go through this connection using prepared
 * statements (see the security baseline). Never concatenate user input
 * into SQL strings.
 */
final class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    public static function connection(): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        /** @var array{host:string,port:int,name:string,user:string,pass:string} $db */
        $db = (require BASE_PATH . '/config/config.php')['db'];

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $db['host'],
            $db['port'],
            $db['name']
        );

        try {
            self::$instance = new PDO($dsn, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            throw new \RuntimeException('Connexion MySQL impossible : ' . $e->getMessage(), 0, $e);
        }

        return self::$instance;
    }

    /**
     * Lightweight health probe used by the /health route.
     */
    public static function ping(): bool
    {
        return (int) self::connection()->query('SELECT 1')->fetchColumn() === 1;
    }
}
