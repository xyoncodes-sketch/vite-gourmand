<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $order */ /** @var array $history */ /** @var array $labels */
/** @var bool $editable */ /** @var bool $canReview */ /** @var bool $hasReview */
?>
<section class="container py-5" style="max-width:820px">
    <nav class="mb-3"><a href="/mon-compte/commandes">&larr; Mes commandes</a></nav>
    <h1 class="h3">Commande n°<?= (int) $order['id'] ?></h1>
    <p><span class="badge text-bg-info"><?= View::e($labels[$order['statut']]) ?></span></p>

    <div class="row g-4">
        <div class="col-md-6">
            <h2 class="h5">Détails</h2>
            <ul class="list-unstyled">
                <li><strong>Menu :</strong> <?= View::e($order['menu_titre']) ?> <span class="text-muted small">(non modifiable)</span></li>
                <li><strong>Personnes :</strong> <?= (int) $order['nb_personnes'] ?></li>
                <li><strong>Livraison :</strong> <?= View::e(date('d/m/Y', strtotime($order['date_livraison']))) ?> à <?= View::e(substr($order['heure_livraison'], 0, 5)) ?></li>
                <li><strong>Adresse :</strong> <?= View::e($order['adresse_livraison']) ?>, <?= View::e($order['code_postal_livraison']) ?> <?= View::e($order['ville_livraison']) ?></li>
            </ul>
        </div>
        <div class="col-md-6">
            <h2 class="h5">Montant</h2>
            <table class="table table-sm">
                <tr><td>Menu</td><td class="text-end"><?= number_format((float) $order['prix_menu'], 2, ',', ' ') ?> €</td></tr>
                <?php if ((float) $order['remise'] > 0): ?><tr class="text-success"><td>Remise</td><td class="text-end">− <?= number_format((float) $order['remise'], 2, ',', ' ') ?> €</td></tr><?php endif; ?>
                <tr><td>Livraison</td><td class="text-end"><?= (float) $order['prix_livraison'] > 0 ? number_format((float) $order['prix_livraison'], 2, ',', ' ') . ' €' : 'Offerte' ?></td></tr>
                <tr class="fw-bold border-top"><td>Total</td><td class="text-end"><?= number_format((float) $order['prix_total'], 2, ',', ' ') ?> €</td></tr>
            </table>
        </div>
    </div>

    <!-- Actions client -->
    <?php if ($editable): ?>
        <div class="d-flex gap-2 my-3">
            <a href="/mon-compte/commandes/<?= (int) $order['id'] ?>/modifier" class="btn btn-outline-primary">Modifier</a>
            <form action="/mon-compte/commandes/<?= (int) $order['id'] ?>/annuler" method="post"
                  onsubmit="return confirm('Confirmer l\'annulation de cette commande ?');">
                <?= Csrf::field() ?>
                <button type="submit" class="btn btn-outline-danger">Annuler la commande</button>
            </form>
        </div>
        <p class="small text-muted">Vous pouvez modifier ou annuler tant que la commande n'a pas été acceptée.</p>
    <?php endif; ?>

    <!-- Suivi de commande (après acceptation) -->
    <h2 class="h5 mt-4">Suivi de la commande</h2>
    <ol class="list-group list-group-numbered">
        <?php foreach ($history as $h): ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?= View::e($labels[$h['statut']] ?? $h['statut']) ?><?php if ($h['commentaire']): ?> <span class="text-muted small">— <?= View::e($h['commentaire']) ?></span><?php endif; ?></span>
                <span class="text-muted small"><?= View::e(date('d/m/Y H:i', strtotime($h['date_changement']))) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>

    <!-- Avis (commande terminée) -->
    <?php if ($canReview): ?>
        <h2 class="h5 mt-4">Laisser un avis</h2>
        <form action="/mon-compte/commandes/<?= (int) $order['id'] ?>/avis" method="post" class="card card-body">
            <?= Csrf::field() ?>
            <div class="mb-3" style="max-width:200px">
                <label for="note" class="form-label">Note (1 à 5) *</label>
                <select class="form-select" id="note" name="note" required>
                    <option value="">—</option>
                    <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> / 5</option><?php endfor; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="commentaire" class="form-label">Commentaire</label>
                <textarea class="form-control" id="commentaire" name="commentaire" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-warning">Envoyer mon avis</button>
        </form>
    <?php elseif ($hasReview): ?>
        <p class="mt-4 text-muted">Vous avez déjà déposé un avis pour cette commande (en attente de modération ou publié).</p>
    <?php endif; ?>
</section>
