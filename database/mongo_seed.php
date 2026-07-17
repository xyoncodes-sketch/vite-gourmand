<?php
/**
 * Seeds the NoSQL analytics store (MongoDB) with events that mirror the
 * relational seed data, and prints the resulting aggregations so you can
 * confirm the admin charts will have data.
 *
 * Usage (after installing the mongodb extension + `composer install`):
 *     php database/mongo_seed.php
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/bootstrap.php';

use App\Services\Mongo;
use App\Services\OrderAnalytics;

echo "== Vite & Gourmand — amorçage analytics NoSQL ==\n";

try {
    // Reset the collection for a clean, reproducible demo.
    Mongo::database()->selectCollection('order_events')->drop();

    // Mirror a few orders across menus so the comparison chart is meaningful.
    $events = [
        ['menu_id' => 3, 'menu_titre' => 'Menu Séminaire',           'nb_personnes' => 10, 'montant' => 225.00],
        ['menu_id' => 3, 'menu_titre' => 'Menu Séminaire',           'nb_personnes' => 8,  'montant' => 180.00],
        ['menu_id' => 1, 'menu_titre' => 'Menu Prestige Mariage',    'nb_personnes' => 25, 'montant' => 1012.50],
        ['menu_id' => 2, 'menu_titre' => 'Menu Cocktail Dînatoire',  'nb_personnes' => 12, 'montant' => 336.00],
        ['menu_id' => 2, 'menu_titre' => 'Menu Cocktail Dînatoire',  'nb_personnes' => 15, 'montant' => 420.00],
        ['menu_id' => 4, 'menu_titre' => 'Menu Végétarien Gourmand', 'nb_personnes' => 6,  'montant' => 144.00],
    ];

    $orderId = 1000;
    foreach ($events as $e) {
        $orderId++;
        OrderAnalytics::record('created',   ['order_id' => $orderId, 'statut' => 'en_attente'] + $e);
        OrderAnalytics::record('completed', ['order_id' => $orderId, 'statut' => 'terminee'] + $e);
    }

    echo "\n-- Commandes par menu --\n";
    foreach (OrderAnalytics::ordersPerMenu() as $r) {
        printf("  %-28s : %d commande(s)\n", $r['menu_titre'], $r['total']);
    }

    echo "\n-- Chiffre d'affaires par menu --\n";
    foreach (OrderAnalytics::revenuePerMenu() as $r) {
        printf("  %-28s : %8.2f €  (%d cmd)\n", $r['menu_titre'], $r['revenue'], $r['orders']);
    }

    echo "\nOK — la base NoSQL contient bien les événements de commande.\n";
} catch (\Throwable $e) {
    fwrite(STDERR, "\nÉCHEC : " . $e->getMessage() . "\n");
    fwrite(STDERR, "Vérifiez que l'extension PHP mongodb est installée, que composer install a été lancé,\n");
    fwrite(STDERR, "et qu'un serveur MongoDB (local ou Atlas) est accessible via MONGO_URI.\n");
    exit(1);
}
