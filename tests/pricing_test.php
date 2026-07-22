<?php
/**
 * Lightweight assertions for the pricing engine (run: php tests/pricing_test.php).
 * Covers every rule from the brief.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/bootstrap.php';

use App\Services\Pricing;

$failures = 0;
$assert = function (string $label, $expected, $actual) use (&$failures): void {
    $ok = abs((float) $expected - (float) $actual) < 0.001;
    printf("[%s] %s  (attendu %s, obtenu %s)\n", $ok ? 'OK ' : 'FAIL', $label, $expected, $actual);
    if (!$ok) { $failures++; }
};

// 1) Bordeaux, exactly the minimum, no discount: 22.50 * 8 = 180, delivery 0.
$r = Pricing::compute(22.50, 8, 8, 'Bordeaux');
$assert('Bordeaux base',        180.00, $r['prix_menu']);
$assert('Bordeaux livraison 0',   0.00, $r['prix_livraison']);
$assert('Bordeaux pas de remise', 0.00, $r['remise']);
$assert('Bordeaux total',       180.00, $r['prix_total']);

// 2) Outside Bordeaux, 20 km: delivery = 5 + 0.59*20 = 16.80.
$r = Pricing::compute(22.50, 8, 8, 'Mérignac', 20);
$assert('Hors Bordeaux livraison', 16.80, $r['prix_livraison']);
$assert('Hors Bordeaux total',    196.80, $r['prix_total']);
$assert('Hors Bordeaux flag',          1, $r['hors_bordeaux'] ? 1 : 0);

// 3) Discount: minimum 8, order 13 (>= 8+5) -> -10% on base.
// base = 22.50 * 13 = 292.50 ; remise = 29.25 ; total (Bordeaux) = 263.25.
$r = Pricing::compute(22.50, 8, 13, 'Bordeaux');
$assert('Remise appliquée',  1, $r['remise_appliquee'] ? 1 : 0);
$assert('Remise montant',  29.25, $r['remise']);
$assert('Remise total',   263.25, $r['prix_total']);

// 4) Just below discount threshold: 12 people (8+4) -> no discount.
$r = Pricing::compute(22.50, 8, 12, 'Bordeaux');
$assert('Sous le seuil: pas de remise', 0.00, $r['remise']);

// 5) Minimum enforced: ordering 3 when min is 8 bills for 8.
$r = Pricing::compute(22.50, 8, 3, 'Bordeaux');
$assert('Minimum imposé (personnes)', 8, $r['nb_personnes']);
$assert('Minimum imposé (base)', 180.00, $r['prix_menu']);

echo $failures === 0 ? "\nTOUS LES TESTS PASSENT\n" : "\n{$failures} TEST(S) EN ÉCHEC\n";
exit($failures === 0 ? 0 : 1);
