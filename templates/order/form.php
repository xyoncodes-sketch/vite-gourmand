<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $menu */ /** @var array $user */ /** @var array $old */ /** @var array $errors */
$err = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$val = fn(string $f, $d = '') => View::e($old[$f] ?? $d);
$min = (int) $menu['nb_personnes_min'];
?>
<section class="container py-5" style="max-width:820px">
    <h1 class="h3 mb-1">Commander : <?= View::e($menu['titre']) ?></h1>
    <p class="text-muted">
        <?= number_format((float) $menu['prix_par_personne'], 2, ',', ' ') ?> € / personne —
        minimum <?= $min ?> personnes.
    </p>

    <form action="/commander" method="post" id="order-form" novalidate
          data-quote-url="/commander/devis"
          data-menu-id="<?= (int) $menu['id'] ?>"
          data-min="<?= $min ?>"
          data-csrf="<?= Csrf::token() ?>">
        <?= Csrf::field() ?>
        <input type="hidden" name="menu_id" value="<?= (int) $menu['id'] ?>">

        <fieldset class="mb-4">
            <legend class="h5">Vos coordonnées</legend>
            <p class="small text-muted">Pré-remplies depuis votre compte (modifiables dans « Mes informations »).</p>
            <div class="row g-2">
                <div class="col-md-6"><input class="form-control" value="<?= View::e($user['prenom'] . ' ' . $user['nom']) ?>" readonly aria-label="Nom"></div>
                <div class="col-md-6"><input class="form-control" value="<?= View::e($user['email']) ?>" readonly aria-label="E-mail"></div>
                <div class="col-md-6 mt-2"><input class="form-control" value="<?= View::e($user['gsm']) ?>" readonly aria-label="Téléphone"></div>
            </div>
        </fieldset>

        <fieldset class="mb-4">
            <legend class="h5">Détails de la commande</legend>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="nb_personnes" class="form-label">Nombre de personnes *</label>
                    <input type="number" class="form-control" id="nb_personnes" name="nb_personnes"
                           min="<?= $min ?>" value="<?= $val('nb_personnes', (string) $min) ?>" required>
                    <div class="form-text">Minimum <?= $min ?>.</div>
                    <?= $err('nb_personnes') ?>
                </div>
                <div class="col-md-4">
                    <label for="date_livraison" class="form-label">Date de livraison *</label>
                    <input type="date" class="form-control" id="date_livraison" name="date_livraison"
                           min="<?= date('Y-m-d') ?>" value="<?= $val('date_livraison') ?>" required>
                    <?= $err('date_livraison') ?>
                </div>
                <div class="col-md-4">
                    <label for="heure_livraison" class="form-label">Heure souhaitée *</label>
                    <input type="time" class="form-control" id="heure_livraison" name="heure_livraison"
                           value="<?= $val('heure_livraison') ?>" required>
                    <?= $err('heure_livraison') ?>
                </div>
                <div class="col-12">
                    <label for="adresse_livraison" class="form-label">Adresse de livraison *</label>
                    <input type="text" class="form-control" id="adresse_livraison" name="adresse_livraison"
                           value="<?= $val('adresse_livraison', $user['adresse_postale'] ?? '') ?>" required>
                    <?= $err('adresse_livraison') ?>
                </div>
                <div class="col-md-4">
                    <label for="code_postal_livraison" class="form-label">Code postal *</label>
                    <input type="text" class="form-control" id="code_postal_livraison" name="code_postal_livraison"
                           value="<?= $val('code_postal_livraison', $user['code_postal'] ?? '') ?>" required>
                    <?= $err('code_postal_livraison') ?>
                </div>
                <div class="col-md-8">
                    <label for="ville_livraison" class="form-label">Ville *</label>
                    <input type="text" class="form-control" id="ville_livraison" name="ville_livraison"
                           value="<?= $val('ville_livraison', $user['ville'] ?? '') ?>" required>
                    <div class="form-text">Livraison offerte à Bordeaux. Hors Bordeaux : 5 € + 0,59 €/km.</div>
                    <?= $err('ville_livraison') ?>
                </div>
                <div class="col-md-4" id="distance-wrap">
                    <label for="distance_km" class="form-label">Distance (km) <span class="text-muted">— hors Bordeaux</span></label>
                    <input type="number" min="0" step="1" class="form-control" id="distance_km" name="distance_km"
                           value="<?= $val('distance_km') ?>">
                    <?= $err('distance_km') ?>
                </div>
            </div>
        </fieldset>

        <!-- Récapitulatif du prix (mis à jour dynamiquement) -->
        <div class="card mb-4" aria-live="polite">
            <div class="card-body">
                <h2 class="h5">Récapitulatif</h2>
                <table class="table table-sm mb-0" id="price-summary">
                    <tbody>
                        <tr><td>Menu (<span data-field="nb">—</span> pers.)</td><td class="text-end" data-field="prix_menu">—</td></tr>
                        <tr class="text-success" data-row="remise" hidden><td>Remise (−10 %)</td><td class="text-end" data-field="remise">—</td></tr>
                        <tr><td>Livraison</td><td class="text-end" data-field="prix_livraison">—</td></tr>
                        <tr class="fw-bold border-top"><td>Total</td><td class="text-end" data-field="prix_total">—</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <button type="submit" class="btn btn-warning btn-lg">Valider la commande</button>
        <a href="/menus/<?= (int) $menu['id'] ?>" class="btn btn-link">Annuler</a>
    </form>
</section>
