<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Database;
use App\Services\Mongo;

/**
 * Diagnostics endpoint. Confirms both database connections succeed and reports
 * the status of optional dependencies (mongodb extension, composer libs).
 * Returns JSON so it can be used as a deployment smoke test.
 */
final class HealthController
{
    public function index(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $checks = [
            'app'   => 'ok',
            'mysql' => $this->probe(static fn () => Database::ping()),
            'mongo' => $this->probe(static fn () => Mongo::ping()),
            'ext_mongodb'   => extension_loaded('mongodb') ? 'ok' : 'missing',
            'composer_deps' => is_file(BASE_PATH . '/vendor/autoload.php') ? 'ok' : 'missing',
        ];

        $healthy = $checks['mysql'] === 'ok' && $checks['mongo'] === 'ok';
        http_response_code($healthy ? 200 : 503);

        echo json_encode([
            'status' => $healthy ? 'healthy' : 'degraded',
            'checks' => $checks,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    private function probe(callable $fn): string
    {
        try {
            return $fn() ? 'ok' : 'fail';
        } catch (\Throwable $e) {
            return 'fail: ' . $e->getMessage();
        }
    }
}
