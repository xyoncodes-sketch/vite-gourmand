<?php use App\Core\View; /** @var array $user */ ?>
<section class="container py-5">
    <h1 class="h3 mb-4">Mon compte</h1>
    <p>Bonjour <strong><?= View::e($user['prenom']) ?> <?= View::e($user['nom']) ?></strong>,
       vous êtes connecté en tant que <strong><?= View::e($user['role']) ?></strong>.</p>

    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Mes commandes</h2>
                    <p class="text-muted small mb-0">Suivi et historique (disponible prochainement).</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Mes informations</h2>
                    <p class="text-muted small mb-0">Modifier vos coordonnées (disponible prochainement).</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Nos menus</h2>
                    <p class="mb-0"><a href="/menus">Parcourir et commander</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
