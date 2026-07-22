<?php
use App\Core\View;
/** @var array $menus */
if (empty($menus)): ?>
    <div class="col-12">
        <div class="alert alert-info" role="status">Aucun menu ne correspond à ces critères.</div>
    </div>
<?php else:
    foreach ($menus as $m): ?>
    <div class="col-sm-6 col-lg-4">
        <article class="card h-100 shadow-sm">
            <div class="menu-thumb" role="img" aria-label="Illustration du menu <?= View::e($m['titre']) ?>">
                <span><?= View::e($m['titre']) ?></span>
            </div>
            <div class="card-body d-flex flex-column">
                <h3 class="h5 card-title"><?= View::e($m['titre']) ?></h3>
                <p class="card-text small text-muted flex-grow-1"><?= View::e(mb_strimwidth($m['description'], 0, 110, '…')) ?></p>
                <ul class="list-unstyled small mb-2">
                    <li><strong>À partir de <?= number_format((float) $m['prix_par_personne'], 2, ',', ' ') ?> €</strong> / personne</li>
                    <li>Minimum <?= (int) $m['nb_personnes_min'] ?> personnes</li>
                    <?php if (!empty($m['themes'])): ?><li>Thème : <?= View::e($m['themes']) ?></li><?php endif; ?>
                    <?php if (!empty($m['regimes'])): ?><li>Régime : <?= View::e($m['regimes']) ?></li><?php endif; ?>
                </ul>
                <a href="/menus/<?= (int) $m['id'] ?>" class="btn btn-outline-dark btn-sm mt-auto">Voir le détail</a>
            </div>
        </article>
    </div>
<?php endforeach;
endif;
