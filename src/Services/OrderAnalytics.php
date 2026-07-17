<?php

declare(strict_types=1);

namespace App\Services;

use MongoDB\Collection;

/**
 * NoSQL analytics for orders (required deliverable).
 *
 * The relational database remains the source of truth for orders. This service
 * mirrors order lifecycle events into a MongoDB collection (`order_events`) so
 * the admin dashboard can compute, from the NON-relational store:
 *   - the number of orders per menu (comparison chart),
 *   - the revenue (chiffre d'affaires) per menu, filterable by menu and period.
 *
 * Sync strategy: record() is called at order creation and on every status
 * change (see Phases 6, 8). Failures are logged but never block the order flow
 * (the relational write already succeeded) — analytics are best-effort.
 *
 * Event document shape:
 *   {
 *     order_id:    int,
 *     menu_id:     int,
 *     menu_titre:  string,
 *     event:       "created" | "status_changed" | "completed" | "cancelled",
 *     statut:      string,
 *     nb_personnes:int,
 *     montant:     float,   // prix_total, used for revenue
 *     created_at:  UTCDateTime
 *   }
 */
final class OrderAnalytics
{
    private const COLLECTION = 'order_events';

    private static function collection(): Collection
    {
        return Mongo::database()->selectCollection(self::COLLECTION);
    }

    /**
     * Record an order event in the NoSQL store. Best-effort: never throws.
     *
     * @param array<string,mixed> $data
     */
    public static function record(string $event, array $data): bool
    {
        try {
            $doc = [
                'order_id'     => (int) ($data['order_id'] ?? 0),
                'menu_id'      => (int) ($data['menu_id'] ?? 0),
                'menu_titre'   => (string) ($data['menu_titre'] ?? ''),
                'event'        => $event,
                'statut'       => (string) ($data['statut'] ?? ''),
                'nb_personnes' => (int) ($data['nb_personnes'] ?? 0),
                'montant'      => (float) ($data['montant'] ?? 0),
                'created_at'   => new \MongoDB\BSON\UTCDateTime(),
            ];
            self::collection()->insertOne($doc);
            return true;
        } catch (\Throwable $e) {
            error_log('OrderAnalytics.record failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Number of orders per menu (event = "created").
     * Returns rows: [{ menu_id, menu_titre, total }].
     *
     * @return array<int, array{menu_id:int, menu_titre:string, total:int}>
     */
    public static function ordersPerMenu(): array
    {
        $pipeline = [
            ['$match' => ['event' => 'created']],
            ['$group' => [
                '_id'        => '$menu_id',
                'menu_titre' => ['$first' => '$menu_titre'],
                'total'      => ['$sum' => 1],
            ]],
            ['$sort' => ['total' => -1]],
        ];

        $out = [];
        foreach (self::collection()->aggregate($pipeline) as $row) {
            $out[] = [
                'menu_id'    => (int) $row['_id'],
                'menu_titre' => (string) $row['menu_titre'],
                'total'      => (int) $row['total'],
            ];
        }
        return $out;
    }

    /**
     * Revenue per menu, optionally filtered by menu and/or period.
     * Revenue counts only completed orders (event = "completed").
     *
     * @param int|null    $menuId Filter on a single menu (null = all).
     * @param string|null $from   ISO date (YYYY-MM-DD) inclusive, or null.
     * @param string|null $to     ISO date (YYYY-MM-DD) inclusive, or null.
     * @return array<int, array{menu_id:int, menu_titre:string, revenue:float, orders:int}>
     */
    public static function revenuePerMenu(?int $menuId = null, ?string $from = null, ?string $to = null): array
    {
        $match = ['event' => 'completed'];
        if ($menuId !== null) {
            $match['menu_id'] = $menuId;
        }
        $dateFilter = [];
        if ($from !== null) {
            $dateFilter['$gte'] = new \MongoDB\BSON\UTCDateTime(strtotime($from . ' 00:00:00') * 1000);
        }
        if ($to !== null) {
            $dateFilter['$lte'] = new \MongoDB\BSON\UTCDateTime(strtotime($to . ' 23:59:59') * 1000);
        }
        if ($dateFilter !== []) {
            $match['created_at'] = $dateFilter;
        }

        $pipeline = [
            ['$match' => $match],
            ['$group' => [
                '_id'        => '$menu_id',
                'menu_titre' => ['$first' => '$menu_titre'],
                'revenue'    => ['$sum' => '$montant'],
                'orders'     => ['$sum' => 1],
            ]],
            ['$sort' => ['revenue' => -1]],
        ];

        $out = [];
        foreach (self::collection()->aggregate($pipeline) as $row) {
            $out[] = [
                'menu_id'    => (int) $row['_id'],
                'menu_titre' => (string) $row['menu_titre'],
                'revenue'    => round((float) $row['revenue'], 2),
                'orders'     => (int) $row['orders'],
            ];
        }
        return $out;
    }
}
