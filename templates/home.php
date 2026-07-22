<?php use App\Core\View; ?>
<section class="hero-accueil text-white text-center d-flex align-items-center">
    <div class="container py-5">
        <h1 class="display-4 fw-bold">Vite &amp; Gourmand</h1>
        <p class="lead">Votre traiteur événementiel à Bordeaux — des menus gourmands, livrés chez vous.</p>
        <a href="/menus" class="btn btn-warning btn-lg mt-3">Découvrir nos menus</a>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-4 text-center">
            <h2 class="h4">Une équipe de professionnels</h2>
            <p>Des chefs passionnés et une équipe dédiée pour faire de votre événement un moment inoubliable.</p>
        </div>
        <div class="col-md-4 text-center">
            <h2 class="h4">Des produits de qualité</h2>
            <p>Nous privilégions les produits frais, locaux et de saison pour composer nos menus.</p>
        </div>
        <div class="col-md-4 text-center">
            <h2 class="h4">Livraison partout en Gironde</h2>
            <p>Livraison offerte sur Bordeaux, et au-delà à un tarif transparent au kilomètre.</p>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <h2 class="h3 text-center mb-4">Les avis de nos clients</h2>
        <?php if (empty($avis)): ?>
            <p class="text-center text-muted">Soyez le premier à laisser un avis !</p>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($avis as $a): ?>
                    <div class="col-md-4">
                        <blockquote class="card h-100">
                            <div class="card-body">
                                <p class="mb-2" aria-label="Note : <?= (int) $a['note'] ?> sur 5">
                                    <?php for ($i = 1; $i <= 5; $i++): ?><span aria-hidden="true"><?= $i <= (int) $a['note'] ? '★' : '☆' ?></span><?php endfor; ?>
                                </p>
                                <p class="card-text">« <?= View::e($a['commentaire']) ?> »</p>
                                <footer class="blockquote-footer mt-2"><?= View::e($a['prenom']) ?></footer>
                            </div>
                        </blockquote>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
