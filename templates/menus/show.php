<?php
use App\Core\Auth;
use App\Core\View;
/** @var array $menu */
$byCourse = ['entree' => [], 'plat' => [], 'dessert' => [], 'boisson' => []];
foreach ($menu['plats'] as $p) { $byCourse[$p['categorie']][] = $p; }
$courseLabels = ['entree' => 'Entrées', 'plat' => 'Plats', 'dessert' => 'Desserts', 'boisson' => 'Boissons'];
$stock = (int) $menu['quantite_restante'];
?>
<section class="container py-5">
    <nav aria-label="fil d'Ariane" class="mb-3">
        <a href="/menus">&larr; Retour aux menus</a>
    </nav>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="menu-thumb menu-thumb-lg" role="img" aria-label="Illustration du menu <?= View::e($menu['titre']) ?>">
                <span><?= View::e($menu['titre']) ?></span>
            </div>
            <?php if (!empty($menu['images'])): ?>
                <div class="row g-2 mt-1">
                    <?php foreach ($menu['images'] as $img): ?>
                        <div class="col-4">
                            <div class="menu-thumb menu-thumb-sm" role="img"
                                 aria-label="<?= View::e($img['alt'] ?? $menu['titre']) ?>"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-6">
            <h1 class="h3"><?= View::e($menu['titre']) ?></h1>
            <p class="lead"><?= number_format((float) $menu['prix_par_personne'], 2, ',', ' ') ?> € / personne</p>
            <p><?= nl2br(View::e($menu['description'])) ?></p>

            <ul class="list-unstyled">
                <li><strong>Nombre minimum de personnes :</strong> <?= (int) $menu['nb_personnes_min'] ?></li>
                <li><strong>Thème :</strong> <?= $menu['themes'] ? View::e(implode(', ', $menu['themes'])) : '—' ?></li>
                <li><strong>Régime :</strong> <?= $menu['regimes'] ? View::e(implode(', ', $menu['regimes'])) : '—' ?></li>
                <li><strong>Disponibilité :</strong>
                    <?php if ($stock > 0): ?>
                        <span class="badge text-bg-success"><?= $stock ?> en stock</span>
                    <?php else: ?>
                        <span class="badge text-bg-secondary">Épuisé</span>
                    <?php endif; ?>
                </li>
            </ul>

            <?php if (!empty($menu['conditions'])): ?>
                <div class="alert alert-warning border-warning" role="note">
                    <h2 class="h6 mb-1">⚠️ Conditions du menu</h2>
                    <p class="mb-0"><?= nl2br(View::e($menu['conditions'])) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($stock > 0): ?>
                <?php if (Auth::check()): ?>
                    <a href="/commander?menu=<?= (int) $menu['id'] ?>" class="btn btn-warning btn-lg">Commander ce menu</a>
                <?php else: ?>
                    <a href="/connexion" class="btn btn-warning btn-lg">Se connecter pour commander</a>
                    <p class="small text-muted mt-2">Vous devez être connecté pour passer commande.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Composition -->
    <h2 class="h4 mt-5">Composition du menu</h2>
    <div class="row g-4 mt-1">
        <?php foreach ($courseLabels as $key => $label): ?>
            <?php if (!empty($byCourse[$key])): ?>
                <div class="col-md-6 col-lg-3">
                    <h3 class="h6 border-bottom pb-1"><?= $label ?></h3>
                    <ul class="list-unstyled small">
                        <?php foreach ($byCourse[$key] as $p): ?>
                            <li class="mb-2">
                                <strong><?= View::e($p['nom']) ?></strong>
                                <?php if (!empty($p['description'])): ?><br><span class="text-muted"><?= View::e($p['description']) ?></span><?php endif; ?>
                                <?php if (!empty($p['allergenes'])): ?>
                                    <br><span class="badge text-bg-light border">Allergènes : <?= View::e($p['allergenes']) ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
