<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Order pricing engine. Implements the brief's rules in one place so they can
 * be unit-tested and reused by the live-price endpoint and the persisted order:
 *
 *  - Base   = price per person × number of people (people >= menu minimum).
 *  - Delivery: 0 € if delivered in Bordeaux; otherwise 5 € flat + 0.59 €/km.
 *  - Discount: −10 % on the menu base when the order has AT LEAST 5 people
 *              more than the menu minimum (people − minimum >= 5).
 *  - Total  = base − discount + delivery.
 *
 * Amounts are rounded to 2 decimals.
 */
final class Pricing
{
    /**
     * @return array{
     *   nb_personnes:int, prix_menu:float, remise:float, prix_livraison:float,
     *   prix_total:float, distance_km:float, hors_bordeaux:bool, remise_appliquee:bool
     * }
     */
    public static function compute(
        float $prixParPersonne,
        int $nbPersonnesMin,
        int $nbPersonnes,
        string $villeLivraison,
        float $distanceKm = 0.0
    ): array {
        $cfg = (require BASE_PATH . '/config/config.php')['business'];

        // Enforce the minimum number of people.
        $people = max($nbPersonnes, $nbPersonnesMin);

        $base = round($prixParPersonne * $people, 2);

        // Discount: at least N extra people over the minimum.
        $discountApplies = ($people - $nbPersonnesMin) >= (int) $cfg['discount_extra_people'];
        $remise = $discountApplies ? round($base * (float) $cfg['discount_rate'], 2) : 0.0;

        // Delivery: free inside the configured city (Bordeaux), else flat + per km.
        $inCity = self::isInFreeCity($villeLivraison, (string) $cfg['delivery_free_city']);
        $distance = $inCity ? 0.0 : max(0.0, $distanceKm);
        $livraison = $inCity
            ? 0.0
            : round((float) $cfg['delivery_base_fee'] + (float) $cfg['delivery_per_km'] * $distance, 2);

        $total = round($base - $remise + $livraison, 2);

        return [
            'nb_personnes'     => $people,
            'prix_menu'        => $base,
            'remise'           => $remise,
            'prix_livraison'   => $livraison,
            'prix_total'       => $total,
            'distance_km'      => $distance,
            'hors_bordeaux'    => !$inCity,
            'remise_appliquee' => $discountApplies,
        ];
    }

    private static function isInFreeCity(string $ville, string $freeCity): bool
    {
        $normalize = static fn(string $s): string => strtolower(trim(preg_replace('/\s+/', ' ', $s)));
        return $normalize($ville) === $normalize($freeCity);
    }
}
