<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $user */ /** @var array $errors */
$err = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$val = fn(string $f) => View::e($user[$f] ?? '');
?>
<section class="container py-5" style="max-width:720px">
    <h1 class="h3 mb-4">Mes informations</h1>

    <form action="/mon-compte/profil" method="post" novalidate>
        <?= Csrf::field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom *</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= $val('nom') ?>" required>
                <?= $err('nom') ?>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom *</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= $val('prenom') ?>" required>
                <?= $err('prenom') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Adresse e-mail</label>
                <input type="email" class="form-control" value="<?= $val('email') ?>" readonly>
                <div class="form-text">L'e-mail (identifiant) n'est pas modifiable.</div>
            </div>
            <div class="col-md-6">
                <label for="gsm" class="form-label">Téléphone *</label>
                <input type="tel" class="form-control" id="gsm" name="gsm" value="<?= $val('gsm') ?>" required>
                <?= $err('gsm') ?>
            </div>
            <div class="col-12">
                <label for="adresse_postale" class="form-label">Adresse postale *</label>
                <input type="text" class="form-control" id="adresse_postale" name="adresse_postale" value="<?= $val('adresse_postale') ?>" required>
                <?= $err('adresse_postale') ?>
            </div>
            <div class="col-md-4">
                <label for="code_postal" class="form-label">Code postal *</label>
                <input type="text" class="form-control" id="code_postal" name="code_postal" value="<?= $val('code_postal') ?>" required>
                <?= $err('code_postal') ?>
            </div>
            <div class="col-md-8">
                <label for="ville" class="form-label">Ville *</label>
                <input type="text" class="form-control" id="ville" name="ville" value="<?= $val('ville') ?>" required>
                <?= $err('ville') ?>
            </div>
        </div>
        <button type="submit" class="btn btn-warning mt-4">Enregistrer</button>
    </form>
</section>
