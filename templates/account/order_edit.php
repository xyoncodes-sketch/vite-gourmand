<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $order */ /** @var array $menu */ /** @var array $errors */
$err = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$val = fn(string $f) => View::e($order[$f] ?? '');
$min = (int) $menu['nb_personnes_min'];
?>
<section class="container py-5" style="max-width:720px">
    <h1 class="h3 mb-1">Modifier la commande n°<?= (int) $order['id'] ?></h1>
    <p class="text-muted">Menu : <strong><?= View::e($menu['titre']) ?></strong> <span class="small">(le menu n'est pas modifiable)</span></p>

    <form action="/mon-compte/commandes/<?= (int) $order['id'] ?>/modifier" method="post" novalidate>
        <?= Csrf::field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="nb_personnes" class="form-label">Personnes *</label>
                <input type="number" class="form-control" id="nb_personnes" name="nb_personnes" min="<?= $min ?>" value="<?= $val('nb_personnes') ?>" required>
                <div class="form-text">Minimum <?= $min ?>.</div>
                <?= $err('nb_personnes') ?>
            </div>
            <div class="col-md-4">
                <label for="date_livraison" class="form-label">Date *</label>
                <input type="date" class="form-control" id="date_livraison" name="date_livraison" min="<?= date('Y-m-d') ?>" value="<?= View::e(substr((string) ($order['date_livraison'] ?? ''), 0, 10)) ?>" required>
                <?= $err('date_livraison') ?>
            </div>
            <div class="col-md-4">
                <label for="heure_livraison" class="form-label">Heure *</label>
                <input type="time" class="form-control" id="heure_livraison" name="heure_livraison" value="<?= View::e(substr((string) ($order['heure_livraison'] ?? ''), 0, 5)) ?>" required>
                <?= $err('heure_livraison') ?>
            </div>
            <div class="col-12">
                <label for="adresse_livraison" class="form-label">Adresse *</label>
                <input type="text" class="form-control" id="adresse_livraison" name="adresse_livraison" value="<?= $val('adresse_livraison') ?>" required>
                <?= $err('adresse_livraison') ?>
            </div>
            <div class="col-md-4">
                <label for="code_postal_livraison" class="form-label">Code postal *</label>
                <input type="text" class="form-control" id="code_postal_livraison" name="code_postal_livraison" value="<?= $val('code_postal_livraison') ?>" required>
                <?= $err('code_postal_livraison') ?>
            </div>
            <div class="col-md-8">
                <label for="ville_livraison" class="form-label">Ville *</label>
                <input type="text" class="form-control" id="ville_livraison" name="ville_livraison" value="<?= $val('ville_livraison') ?>" required>
                <div class="form-text">Hors Bordeaux, renseignez la distance.</div>
                <?= $err('ville_livraison') ?>
            </div>
            <div class="col-md-4">
                <label for="distance_km" class="form-label">Distance (km)</label>
                <input type="number" min="0" step="1" class="form-control" id="distance_km" name="distance_km" value="<?= $val('distance_km') ?>">
                <?= $err('distance_km') ?>
            </div>
        </div>
        <button type="submit" class="btn btn-warning mt-4">Enregistrer</button>
        <a href="/mon-compte/commandes/<?= (int) $order['id'] ?>" class="btn btn-link">Annuler</a>
    </form>
</section>
