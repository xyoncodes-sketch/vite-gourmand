<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Avis;

final class HomeController
{
    public function index(): void
    {
        View::render('home', [
            'title' => 'Accueil',
            'avis'  => Avis::validated(6),
        ]);
    }
}
