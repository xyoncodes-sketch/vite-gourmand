<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array|null $plat */ /** @var array $allergenes */ /** @var array $errors */
$id = $plat['id'] ?? null;
$val = fn(string $f, $d = '') => View::e($plat[$f] ?? $d);
$err = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$aIds = $plat['allergene_ids'] ?? [];
$cats = ['entree' => 'Entrée', 'plat' => 'Plat', 'dessert' => 'Dessert', 'boisson' => 'Boisson'];
$action = $id ? "/gestion/plats/{$id}/modifier" : '/gestion/plats/nouveau';
?>
<?= View::capture('partials/staff_nav', ['active' => 'plats']) ?>
<section class="container pb-5" style="max-width:640px">
    <h1 class="h3 mb-4"><?= $id ? 'Modifier' : 'Nouveau' ?> plat</h1>
    <form action="<?= $action ?>" method="post" novalidate>
        <?= Csrf::field() ?>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= $val('nom') ?>" required>
            <?= $err('nom') ?>
        </div>
        <div class="mb-3">
            <label for="categorie" class="form-label">Catégorie *</label>
            <select class="form-select" id="categorie" name="categorie" required>
                <?php foreach ($cats as $k => $lbl): ?>
                    <option value="<?= $k ?>" <?= ($plat['categorie'] ?? '') === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="2"><?= $val('description') ?></textarea>
        </div>
        <fieldset class="mb-3">
            <legend class="h6">Allergènes</legend>
            <div class="row">
                <?php foreach ($allergenes as $a): ?>
                    <div class="col-6 col-md-4 form-check">
                        <input class="form-check-input" type="checkbox" name="allergenes[]" value="<?= (int) $a['id'] ?>" id="alg<?= (int) $a['id'] ?>" <?= in_array((int) $a['id'], $aIds, true) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="alg<?= (int) $a['id'] ?>"><?= View::e($a['nom']) ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <button type="submit" class="btn btn-warning">Enregistrer</button>
        <a href="/gestion/plats" class="btn btn-link">Annuler</a>
    </form>
</section>
