<?php
use App\Core\View;
/** @var array $menus */ /** @var array $themes */ /** @var array $regimes */
?>
<section class="container py-5">
    <h1 class="h3 mb-4">Nos menus</h1>

    <div class="row g-4">
        <!-- Filtres -->
        <aside class="col-lg-3">
            <form id="menu-filters" aria-label="Filtrer les menus" class="card card-body">
                <h2 class="h6">Filtrer</h2>

                <div class="mb-3">
                    <label for="f-prix-min" class="form-label">Prix min (€/pers.)</label>
                    <input type="number" min="0" step="1" class="form-control form-control-sm" id="f-prix-min" name="prix_min">
                </div>
                <div class="mb-3">
                    <label for="f-prix-max" class="form-label">Prix max (€/pers.)</label>
                    <input type="number" min="0" step="1" class="form-control form-control-sm" id="f-prix-max" name="prix_max">
                </div>
                <div class="mb-3">
                    <label for="f-personnes" class="form-label">Nombre de personnes</label>
                    <input type="number" min="1" step="1" class="form-control form-control-sm" id="f-personnes" name="personnes"
                           aria-describedby="f-personnes-help">
                    <div id="f-personnes-help" class="form-text">Affiche les menus acceptant ce nombre.</div>
                </div>
                <div class="mb-3">
                    <label for="f-theme" class="form-label">Thème</label>
                    <select class="form-select form-select-sm" id="f-theme" name="theme">
                        <option value="">Tous</option>
                        <?php foreach ($themes as $t): ?>
                            <option value="<?= (int) $t['id'] ?>"><?= View::e($t['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="f-regime" class="form-label">Régime</label>
                    <select class="form-select form-select-sm" id="f-regime" name="regime">
                        <option value="">Tous</option>
                        <?php foreach ($regimes as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= View::e($r['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="reset" class="btn btn-outline-secondary btn-sm">Réinitialiser</button>
            </form>
        </aside>

        <!-- Résultats -->
        <div class="col-lg-9">
            <p id="menu-status" class="visually-hidden" role="status" aria-live="polite"></p>
            <div id="menu-results" class="row g-4">
                <?= View::capture('menus/_cards', ['menus' => $menus]) ?>
            </div>
        </div>
    </div>
</section>
