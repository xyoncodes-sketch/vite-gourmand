<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $menus */
?>
<?= View::capture('partials/staff_nav', ['active' => 'menus']) ?>
<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Gestion des menus</h1>
        <a href="/gestion/menus/nouveau" class="btn btn-warning">+ Nouveau menu</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Titre</th><th>Prix/pers.</th><th>Min.</th><th>Stock</th><th>Actif</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($menus as $m): ?>
                    <tr>
                        <td><?= View::e($m['titre']) ?></td>
                        <td><?= number_format((float) $m['prix_par_personne'], 2, ',', ' ') ?> €</td>
                        <td><?= (int) $m['nb_personnes_min'] ?></td>
                        <td><?= (int) $m['quantite_restante'] ?></td>
                        <td><?= (int) $m['actif'] ? '<span class="badge text-bg-success">Oui</span>' : '<span class="badge text-bg-secondary">Non</span>' ?></td>
                        <td class="text-nowrap">
                            <a href="/gestion/menus/<?= (int) $m['id'] ?>/modifier" class="btn btn-sm btn-outline-dark">Modifier</a>
                            <?php if ((int) $m['actif']): ?>
                            <form action="/gestion/menus/<?= (int) $m['id'] ?>/supprimer" method="post" class="d-inline" onsubmit="return confirm('Désactiver ce menu ?');">
                                <?= Csrf::field() ?>
                                <button class="btn btn-sm btn-outline-danger">Désactiver</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
