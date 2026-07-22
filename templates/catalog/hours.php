<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $horaires */
$fmt = fn(?string $t) => $t ? substr($t, 0, 5) : '';
?>
<?= View::capture('partials/staff_nav', ['active' => 'hours']) ?>
<section class="container pb-5" style="max-width:720px">
    <h1 class="h3 mb-4">Horaires d'ouverture</h1>
    <form action="/gestion/horaires" method="post">
        <?= Csrf::field() ?>
        <table class="table align-middle">
            <thead><tr><th>Jour</th><th>Ouverture</th><th>Fermeture</th><th>Fermé</th></tr></thead>
            <tbody>
                <?php foreach ($horaires as $h): $id = (int) $h['id']; ?>
                    <tr>
                        <td class="text-capitalize"><?= View::e($h['jour']) ?></td>
                        <td><input type="time" class="form-control form-control-sm" name="horaire[<?= $id ?>][ouverture]" value="<?= $fmt($h['heure_ouverture']) ?>"></td>
                        <td><input type="time" class="form-control form-control-sm" name="horaire[<?= $id ?>][fermeture]" value="<?= $fmt($h['heure_fermeture']) ?>"></td>
                        <td><input type="checkbox" class="form-check-input" name="horaire[<?= $id ?>][ferme]" value="1" <?= (int) $h['ferme'] ? 'checked' : '' ?>></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" class="btn btn-warning">Enregistrer les horaires</button>
    </form>
</section>
