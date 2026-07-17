<?php

declare(strict_types=1);

namespace App\Services;

use MongoDB\Client;
use MongoDB\Database;

/**
 * MongoDB connection service (singleton) for the NoSQL analytics store.
 *
 * The NoSQL database backs the admin statistics (orders per menu, revenue
 * per menu) as required by the brief. Requires the PHP `mongodb` extension
 * and the `mongodb/mongodb` library (composer).
 */
final class Mongo
{
    private static ?Client $client = null;

    public static function client(): Client
    {
        if (self::$client instanceof Client) {
            return self::$client;
        }

        if (!extension_loaded('mongodb')) {
            throw new \RuntimeException(
                "L'extension PHP « mongodb » n'est pas installée. "
                . 'Voir README.md, section « Installation de MongoDB ».'
            );
        }
        if (!class_exists(Client::class)) {
            throw new \RuntimeException(
                'La librairie mongodb/mongodb est absente. Lancez « composer install ».'
            );
        }

        /** @var array{uri:string,db:string} $cfg */
        $cfg = (require BASE_PATH . '/config/config.php')['mongo'];
        self::$client = new Client($cfg['uri']);

        return self::$client;
    }

    public static function database(): Database
    {
        /** @var array{uri:string,db:string} $cfg */
        $cfg = (require BASE_PATH . '/config/config.php')['mongo'];
        return self::client()->selectDatabase($cfg['db']);
    }

    /**
     * Health probe used by /health. Returns true if the server answers a ping.
     */
    public static function ping(): bool
    {
        $result = self::database()->command(['ping' => 1])->toArray();
        return (float) ($result[0]['ok'] ?? 0) === 1.0;
    }
}
