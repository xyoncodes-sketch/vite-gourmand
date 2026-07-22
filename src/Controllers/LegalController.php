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
}
