<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $plats */
?>
<?= View::capture('partials/staff_nav', ['active' => 'plats']) ?>
<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Gestion des plats</h1>
        <a href="/gestion/plats/nouveau" class="btn btn-warning">+ Nouveau plat</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nom</th><th>Catégorie</th><th>Allergènes</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($plats as $p): ?>
                    <tr>
                        <td><?= View::e($p['nom']) ?></td>
                        <td><?= View::e($p['categorie']) ?></td>
                        <td class="small text-muted"><?= View::e($p['allergenes'] ?? '—') ?></td>
                        <td class="text-nowrap">
                            <a href="/gestion/plats/<?= (int) $p['id'] ?>/modifier" class="btn btn-sm btn-outline-dark">Modifier</a>
                            <form action="/gestion/plats/<?= (int) $p['id'] ?>/supprimer" method="post" class="d-inline" onsubmit="return confirm('Supprimer ce plat ?');">
                                <?= Csrf::field() ?>
                                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
