<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $employees */ /** @var array $errors */ /** @var array $old */
$err = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$val = fn(string $f) => View::e($old[$f] ?? '');
?>
<?= View::capture('partials/staff_nav', ['active' => 'employees']) ?>
<section class="container pb-5">
    <h1 class="h3 mb-4">Gestion des employés</h1>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Créer un compte employé</h2>
                    <p class="small text-muted">L'employé recevra un e-mail l'informant de la création du compte, <strong>sans le mot de passe</strong> (à communiquer par l'administrateur).</p>
                    <form action="/admin/employes/nouveau" method="post" novalidate>
                        <?= Csrf::field() ?>
                        <div class="mb-2"><label for="nom" class="form-label">Nom *</label><input class="form-control" id="nom" name="nom" value="<?= $val('nom') ?>" required><?= $err('nom') ?></div>
                        <div class="mb-2"><label for="prenom" class="form-label">Prénom *</label><input class="form-control" id="prenom" name="prenom" value="<?= $val('prenom') ?>" required><?= $err('prenom') ?></div>
                        <div class="mb-2"><label for="email" class="form-label">E-mail (identifiant) *</label><input type="email" class="form-control" id="email" name="email" value="<?= $val('email') ?>" required><?= $err('email') ?></div>
                        <div class="mb-2"><label for="gsm" class="form-label">Téléphone *</label><input type="tel" class="form-control" id="gsm" name="gsm" value="<?= $val('gsm') ?>" required><?= $err('gsm') ?></div>
                        <div class="mb-3"><label for="password" class="form-label">Mot de passe *</label>
                            <input type="password" class="form-control" id="password" name="password" required
                                   pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{10,}" minlength="10">
                            <div class="form-text">Min. 10 caractères, majuscule, minuscule, chiffre, caractère spécial.</div>
                            <?= $err('password') ?>
                        </div>
                        <button class="btn btn-warning">Créer le compte</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <table class="table align-middle">
                <thead><tr><th>Employé</th><th>E-mail</th><th>Statut</th><th></th></tr></thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr><td colspan="4" class="text-muted">Aucun employé.</td></tr>
                    <?php else: foreach ($employees as $e): ?>
                        <tr>
                            <td><?= View::e($e['prenom'] . ' ' . $e['nom']) ?></td>
                            <td class="small"><?= View::e($e['email']) ?></td>
                            <td><?= (int) $e['actif'] ? '<span class="badge text-bg-success">Actif</span>' : '<span class="badge text-bg-secondary">Désactivé</span>' ?></td>
                            <td>
                                <form action="/admin/employes/<?= (int) $e['id'] ?>/statut" method="post" class="d-inline">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="active" value="<?= (int) $e['actif'] ? '0' : '1' ?>">
                                    <button class="btn btn-sm <?= (int) $e['actif'] ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                                        <?= (int) $e['actif'] ? 'Désactiver' : 'Réactiver' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
