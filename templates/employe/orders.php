<?php
use App\Core\View;
/** @var array $orders */ /** @var array $labels */ /** @var array $statuts */ /** @var string $fStatut */ /** @var int $fClient */
?>
<?= View::capture('partials/staff_nav', ['active' => 'orders']) ?>
<section class="container pb-5">
    <h1 class="h3 mb-4">Gestion des commandes</h1>

    <form method="get" action="/employe/commandes" class="row g-2 align-items-end mb-4">
        <div class="col-auto">
            <label for="f-statut" class="form-label">Statut</label>
            <select class="form-select form-select-sm" id="f-statut" name="statut">
                <option value="">Tous</option>
                <?php foreach ($statuts as $k => $lbl): ?>
                    <option value="<?= $k ?>" <?= $fStatut === $k ? 'selected' : '' ?>><?= View::e($lbl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <label for="f-client" class="form-label">ID client</label>
            <input type="number" class="form-control form-control-sm" id="f-client" name="client" value="<?= $fClient ?: '' ?>" placeholder="ex : 3">
        </div>
        <div class="col-auto"><button class="btn btn-sm btn-primary">Filtrer</button> <a href="/employe/commandes" class="btn btn-sm btn-link">Réinitialiser</a></div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>N°</th><th>Client</th><th>Menu</th><th>Livraison</th><th>Total</th><th>Statut</th><th></th></tr></thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="text-muted">Aucune commande.</td></tr>
                <?php else: foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int) $o['id'] ?></td>
                        <td><?= View::e($o['prenom'] . ' ' . $o['nom']) ?> <span class="text-muted small">#<?= (int) $o['utilisateur_id'] ?></span></td>
                        <td><?= View::e($o['menu_titre']) ?></td>
                        <td><?= View::e(date('d/m/Y', strtotime($o['date_livraison']))) ?></td>
                        <td><?= number_format((float) $o['prix_total'], 2, ',', ' ') ?> €</td>
                        <td><span class="badge text-bg-secondary"><?= View::e($labels[$o['statut']]) ?></span></td>
                        <td><a href="/employe/commandes/<?= (int) $o['id'] ?>" class="btn btn-sm btn-outline-dark">Gérer</a></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>
