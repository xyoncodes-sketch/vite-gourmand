<?php
use App\Core\View;
/** @var array $orders */ /** @var array $labels */
$badge = [
    'en_attente' => 'secondary', 'accepte' => 'info', 'en_preparation' => 'primary',
    'en_cours_livraison' => 'primary', 'livre' => 'success',
    'attente_retour_materiel' => 'warning', 'terminee' => 'success', 'annulee' => 'danger',
];
?>
<section class="container py-5">
    <h1 class="h3 mb-4">Mes commandes</h1>

    <?php if (empty($orders)): ?>
        <p>Vous n'avez pas encore de commande. <a href="/menus">Découvrir nos menus</a>.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th scope="col">N°</th><th scope="col">Menu</th><th scope="col">Livraison</th><th scope="col">Total</th><th scope="col">Statut</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?= (int) $o['id'] ?></td>
                            <td><?= View::e($o['menu_titre']) ?></td>
                            <td><?= View::e(date('d/m/Y', strtotime($o['date_livraison']))) ?></td>
                            <td><?= number_format((float) $o['prix_total'], 2, ',', ' ') ?> €</td>
                            <td><span class="badge text-bg-<?= $badge[$o['statut']] ?? 'secondary' ?>"><?= View::e($labels[$o['statut']]) ?></span></td>
                            <td><a href="/mon-compte/commandes/<?= (int) $o['id'] ?>" class="btn btn-sm btn-outline-dark">Détail</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
