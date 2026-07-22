<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array|null $menu */ /** @var array $plats */ /** @var array $themes */ /** @var array $regimes */ /** @var array $errors */
$id = $menu['id'] ?? null;
$val = fn(string $f, $d = '') => View::e($menu[$f] ?? $d);
$err = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$checked = fn(array $ids, int $x) => in_array($x, $ids, true) ? 'checked' : '';
$platIds = $menu['plat_ids'] ?? [];
$themeIds = $menu['theme_ids'] ?? [];
$regimeIds = $menu['regime_ids'] ?? [];
$action = $id ? "/gestion/menus/{$id}/modifier" : '/gestion/menus/nouveau';
?>
<?= View::capture('partials/staff_nav', ['active' => 'menus']) ?>
<section class="container pb-5" style="max-width:820px">
    <h1 class="h3 mb-4"><?= $id ? 'Modifier' : 'Nouveau' ?> menu</h1>
    <form action="<?= $action ?>" method="post" novalidate>
        <?= Csrf::field() ?>
        <div class="row g-3">
            <div class="col-12">
                <label for="titre" class="form-label">Titre *</label>
                <input type="text" class="form-control" id="titre" name="titre" value="<?= $val('titre') ?>" required>
                <?= $err('titre') ?>
            </div>
            <div class="col-12">
                <label for="description" class="form-label">Description *</label>
                <textarea class="form-control" id="description" name="description" rows="3" required><?= $val('description') ?></textarea>
                <?= $err('description') ?>
            </div>
            <div class="col-md-3">
                <label for="prix_par_personne" class="form-label">Prix/pers. (€) *</label>
                <input type="number" step="0.01" min="0" class="form-control" id="prix_par_personne" name="prix_par_personne" value="<?= $val('prix_par_personne') ?>" required>
                <?= $err('prix_par_personne') ?>
            </div>
            <div class="col-md-3">
                <label for="nb_personnes_min" class="form-label">Min. personnes *</label>
                <input type="number" min="1" class="form-control" id="nb_personnes_min" name="nb_personnes_min" value="<?= $val('nb_personnes_min', '1') ?>" required>
            </div>
            <div class="col-md-3">
                <label for="quantite_restante" class="form-label">Stock</label>
                <input type="number" min="0" class="form-control" id="quantite_restante" name="quantite_restante" value="<?= $val('quantite_restante', '0') ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="actif" name="actif" value="1" <?= (!isset($menu['actif']) || (int) $menu['actif']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="actif">Actif</label>
                </div>
            </div>
            <div class="col-12">
                <label for="conditions" class="form-label">Conditions du menu</label>
                <textarea class="form-control" id="conditions" name="conditions" rows="2"><?= $val('conditions') ?></textarea>
            </div>

            <div class="col-md-6">
                <fieldset><legend class="h6">Plats</legend>
                    <div style="max-height:200px;overflow:auto" class="border rounded p-2">
                    <?php foreach ($plats as $p): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="plats[]" value="<?= (int) $p['id'] ?>" id="plat<?= (int) $p['id'] ?>" <?= $checked($platIds, (int) $p['id']) ?>>
                            <label class="form-check-label" for="plat<?= (int) $p['id'] ?>"><?= View::e($p['nom']) ?> <span class="text-muted small">(<?= View::e($p['categorie']) ?>)</span></label>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </fieldset>
            </div>
            <div class="col-md-3">
                <fieldset><legend class="h6">Thèmes</legend>
                    <?php foreach ($themes as $t): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="themes[]" value="<?= (int) $t['id'] ?>" id="theme<?= (int) $t['id'] ?>" <?= $checked($themeIds, (int) $t['id']) ?>>
                            <label class="form-check-label" for="theme<?= (int) $t['id'] ?>"><?= View::e($t['nom']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>
            </div>
            <div class="col-md-3">
                <fieldset><legend class="h6">Régimes</legend>
                    <?php foreach ($regimes as $r): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="regimes[]" value="<?= (int) $r['id'] ?>" id="reg<?= (int) $r['id'] ?>" <?= $checked($regimeIds, (int) $r['id']) ?>>
                            <label class="form-check-label" for="reg<?= (int) $r['id'] ?>"><?= View::e($r['nom']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>
            </div>
        </div>
        <button type="submit" class="btn btn-warning mt-4">Enregistrer</button>
        <a href="/gestion/menus" class="btn btn-link">Annuler</a>
    </form>
</section>
