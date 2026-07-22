<?php use App\Core\View; /** @var int $pending */ ?>
<?= View::capture('partials/staff_nav', ['active' => 'dashboard']) ?>
<section class="container pb-5">
    <h1 class="h3 mb-4">Espace employé</h1>
    <div class="row g-3">
        <div class="col-md-4"><a class="card text-decoration-none h-100" href="/employe/commandes"><div class="card-body"><h2 class="h5">Commandes</h2><p class="text-muted mb-0">Gérer et suivre les commandes.</p></div></a></div>
        <div class="col-md-4"><a class="card text-decoration-none h-100" href="/employe/avis"><div class="card-body"><h2 class="h5">Avis <?php if ($pending): ?><span class="badge text-bg-warning"><?= $pending ?></span><?php endif; ?></h2><p class="text-muted mb-0">Modérer les avis clients.</p></div></a></div>
        <div class="col-md-4"><a class="card text-decoration-none h-100" href="/gestion/menus"><div class="card-body"><h2 class="h5">Catalogue</h2><p class="text-muted mb-0">Menus, plats et horaires.</p></div></a></div>
    </div>
</section>
