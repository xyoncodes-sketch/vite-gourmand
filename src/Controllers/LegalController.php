<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

/**
 * Legal / regulatory pages. Privacy policy (RGPD) here; mentions légales and
 * CGV are added in Phase 10.
 */
final class LegalController
{
    public function privacy(): void
    {
        View::render('legal/confidentialite', ['title' => 'Politique de confidentialité']);
    }

    public function mentions(): void
    {
        View::render('legal/mentions', ['title' => 'Mentions légales']);
    }

    public function cgv(): void
    {
        $cfg = (require BASE_PATH . '/config/config.php')['business'];
        View::render('legal/cgv', [
            'title'    => 'Conditions générales de vente',
            'fee'      => (float) $cfg['material_return_fee'],
            'days'     => (int) $cfg['material_return_days'],
            'baseFee'  => (float) $cfg['delivery_base_fee'],
            'perKm'    => (float) $cfg['delivery_per_km'],
            'freeCity' => (string) $cfg['delivery_free_city'],
        ]);
    }
}
