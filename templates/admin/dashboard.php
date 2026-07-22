<?php
use App\Core\View;
/** @var array $ordersPerMenu */ /** @var array $revenue */ /** @var float $revenueTotal */
/** @var array $menus */ /** @var int|null $fMenu */ /** @var ?string $fFrom */ /** @var ?string $fTo */
$labelsOrders = array_map(static fn($r) => $r['menu_titre'], $ordersPerMenu);
$dataOrders   = array_map(static fn($r) => $r['total'], $ordersPerMenu);
$labelsRev    = array_map(static fn($r) => $r['menu_titre'], $revenue);
$dataRev      = array_map(static fn($r) => $r['revenue'], $revenue);
?>
<?= View::capture('partials/staff_nav', ['active' => 'admin']) ?>
<section class="container pb-5">
    <h1 class="h3 mb-4">Tableau de bord — statistiques (NoSQL / MongoDB)</h1>

    <div class="row g-4">
        <!-- Commandes par menu -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Nombre de commandes par menu</h2>
                    <?php if (empty($ordersPerMenu)): ?>
                        <p class="text-muted">Aucune donnée pour le moment.</p>
                    <?php else: ?>
                        <canvas id="chartOrders" height="220" role="img" aria-label="Graphique du nombre de commandes par menu"></canvas>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Chiffre d'affaires par menu -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Chiffre d'affaires par menu</h2>
                    <form method="get" action="/admin" class="row g-2 align-items-end mb-3">
                        <div class="col-auto">
                            <label for="f-menu" class="form-label small mb-0">Menu</label>
                            <select class="form-select form-select-sm" id="f-menu" name="menu">
                                <option value="">Tous</option>
                                <?php foreach ($menus as $m): ?>
                                    <option value="<?= (int) $m['id'] ?>" <?= $fMenu === (int) $m['id'] ? 'selected' : '' ?>><?= View::e($m['titre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label for="f-from" class="form-label small mb-0">Du</label>
                            <input type="date" class="form-control form-control-sm" id="f-from" name="from" value="<?= View::e($fFrom ?? '') ?>">
                        </div>
                        <div class="col-auto">
                            <label for="f-to" class="form-label small mb-0">Au</label>
                            <input type="date" class="form-control form-control-sm" id="f-to" name="to" value="<?= View::e($fTo ?? '') ?>">
                        </div>
                        <div class="col-auto"><button class="btn btn-sm btn-primary">Filtrer</button></div>
                    </form>

                    <?php if (empty($revenue)): ?>
                        <p class="text-muted">Aucun chiffre d'affaires sur cette période.</p>
                    <?php else: ?>
                        <canvas id="chartRevenue" height="200" role="img" aria-label="Graphique du chiffre d'affaires par menu"></canvas>
                        <table class="table table-sm mt-3">
                            <thead><tr><th>Menu</th><th class="text-end">CA</th><th class="text-end">Commandes</th></tr></thead>
                            <tbody>
                                <?php foreach ($revenue as $r): ?>
                                    <tr><td><?= View::e($r['menu_titre']) ?></td><td class="text-end"><?= number_format($r['revenue'], 2, ',', ' ') ?> €</td><td class="text-end"><?= (int) $r['orders'] ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot><tr class="fw-bold"><td>Total</td><td class="text-end"><?= number_format($revenueTotal, 2, ',', ' ') ?> €</td><td></td></tr></tfoot>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($ordersPerMenu) || !empty($revenue)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
(function () {
    const palette = ['#6b3f2b', '#e0a458', '#8a5a3b', '#c98b4b', '#a6703f', '#d9b382'];
    const ordersData = <?= json_encode(['labels' => $labelsOrders, 'data' => $dataOrders], JSON_UNESCAPED_UNICODE) ?>;
    const revenueData = <?= json_encode(['labels' => $labelsRev, 'data' => $dataRev], JSON_UNESCAPED_UNICODE) ?>;

    if (document.getElementById('chartOrders') && window.Chart) {
        new Chart(document.getElementById('chartOrders'), {
            type: 'bar',
            data: { labels: ordersData.labels, datasets: [{ label: 'Commandes', data: ordersData.data, backgroundColor: palette }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }
    if (document.getElementById('chartRevenue') && window.Chart) {
        new Chart(document.getElementById('chartRevenue'), {
            type: 'bar',
            data: { labels: revenueData.labels, datasets: [{ label: "Chiffre d'affaires (€)", data: revenueData.data, backgroundColor: palette }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }
})();
</script>
<?php endif; ?>
