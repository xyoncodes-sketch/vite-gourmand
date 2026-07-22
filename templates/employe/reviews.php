<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $avis */
?>
<?= View::capture('partials/staff_nav', ['active' => 'reviews']) ?>
<section class="container pb-5" style="max-width:820px">
    <h1 class="h3 mb-4">Modération des avis</h1>

    <?php if (empty($avis)): ?>
        <p class="text-muted">Aucun avis en attente de modération.</p>
    <?php else: foreach ($avis as $a): ?>
        <div class="card mb-3">
            <div class="card-body">
                <p class="mb-1"><strong><?= View::e($a['prenom'] . ' ' . $a['nom']) ?></strong>
                   — note <?= (int) $a['note'] ?>/5 — commande n°<?= (int) $a['commande_id'] ?>
                   <span class="text-muted small"><?= View::e(date('d/m/Y', strtotime($a['date_creation']))) ?></span></p>
                <p class="mb-3">« <?= View::e($a['commentaire']) ?> »</p>
                <form action="/employe/avis/<?= (int) $a['id'] ?>/moderer" method="post" class="d-inline">
                    <?= Csrf::field() ?>
                    <button name="decision" value="valider" class="btn btn-sm btn-success">Valider (publier)</button>
                    <button name="decision" value="refuser" class="btn btn-sm btn-outline-danger">Refuser</button>
                </form>
            </div>
        </div>
    <?php endforeach; endif; ?>
</section>
