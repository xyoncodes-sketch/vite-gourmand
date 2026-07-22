<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;

/**
 * Authenticated user's account area. Minimal dashboard here; the full
 * order list, profile edit, tracking and reviews are added in Phase 7.
 */
final class AccountController
{
    public function index(): void
    {
        Auth::requireLogin();
        View::render('account/index', [
            'title' => 'Mon compte',
            'user'  => Auth::user(),
        ]);
    }
}
