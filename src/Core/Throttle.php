<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Simple session-based rate limiter for sensitive endpoints (login,
 * password reset) — security baseline 0.4. Not distributed, but sufficient
 * to blunt brute-force from a single session/browser.
 */
final class Throttle
{
    /**
     * @return bool True if the action is allowed, false if the limit is hit.
     */
    public static function attempt(string $key, int $maxAttempts = 5, int $decaySeconds = 900): bool
    {
        $now = time();
        $bucket = $_SESSION['_throttle'][$key] ?? ['count' => 0, 'reset' => $now + $decaySeconds];

        if ($now > $bucket['reset']) {
            $bucket = ['count' => 0, 'reset' => $now + $decaySeconds];
        }

        $bucket['count']++;
        $_SESSION['_throttle'][$key] = $bucket;

        return $bucket['count'] <= $maxAttempts;
    }

    public static function clear(string $key): void
    {
        unset($_SESSION['_throttle'][$key]);
    }

    public static function retryAfter(string $key): int
    {
        $reset = $_SESSION['_throttle'][$key]['reset'] ?? time();
        return max(0, $reset - time());
    }
}
