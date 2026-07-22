<?php
use App\Core\Auth;
/** @var string|null $active */
$active = $active ?? '';
$isAdmin = Auth::is(Auth::ROLE_ADMIN);
$link = function (string $key, string $href, string $label) use ($active): string {
    $cls = $active === $key ? 'nav-link active' : 'nav-link';
    return '<li class="nav-item"><a class="' . $cls . '" href="' . $href . '">' . $label . '</a></li>';
};
?>
<nav class="bg-body-tertiary border-bottom mb-4" aria-label="Navigation back-office">
    <div class="container">
        <ul class="nav nav-pills py-2">
            <?php if ($isAdmin): ?>
                <?= $link('admin', '/admin', '📊 Tableau de bord admin') ?>
            <?php else: ?>
                <?= $link('dashboard', '/employe', 'Accueil') ?>
            <?php endif; ?>
            <?= $link('orders', '/employe/commandes', 'Commandes') ?>
            <?= $link('reviews', '/employe/avis', 'Avis') ?>
            <?= $link('menus', '/gestion/menus', 'Menus') ?>
            <?= $link('plats', '/gestion/plats', 'Plats') ?>
            <?= $link('hours', '/gestion/horaires', 'Horaires') ?>
            <?php if ($isAdmin): ?>
                <?= $link('employees', '/admin/employes', 'Employés') ?>
            <?php endif; ?>
        </ul>
    </div>
</nav>
