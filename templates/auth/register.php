<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $old */ /** @var array $errors */
$e = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$val = fn(string $f) => View::e($old[$f] ?? '');
$cls = fn(string $f) => isset($errors[$f]) ? 'is-invalid' : '';
?>
<section class="container py-5" style="max-width:720px">
    <h1 class="h3 mb-4">Créer un compte</h1>

    <form action="/inscription" method="post" novalidate>
        <?= Csrf::field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom *</label>
                <input type="text" class="form-control <?= $cls('nom') ?>" id="nom" name="nom" value="<?= $val('nom') ?>" required autocomplete="family-name">
                <?= $e('nom') ?>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom *</label>
                <input type="text" class="form-control <?= $cls('prenom') ?>" id="prenom" name="prenom" value="<?= $val('prenom') ?>" required autocomplete="given-name">
                <?= $e('prenom') ?>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Adresse e-mail *</label>
                <input type="email" class="form-control <?= $cls('email') ?>" id="email" name="email" value="<?= $val('email') ?>" required autocomplete="email">
                <?= $e('email') ?>
            </div>
            <div class="col-md-6">
                <label for="gsm" class="form-label">Téléphone (GSM) *</label>
                <input type="tel" class="form-control <?= $cls('gsm') ?>" id="gsm" name="gsm" value="<?= $val('gsm') ?>" required autocomplete="tel" placeholder="0612345678">
                <?= $e('gsm') ?>
            </div>
            <div class="col-12">
                <label for="adresse_postale" class="form-label">Adresse postale *</label>
                <input type="text" class="form-control <?= $cls('adresse_postale') ?>" id="adresse_postale" name="adresse_postale" value="<?= $val('adresse_postale') ?>" required autocomplete="street-address">
                <?= $e('adresse_postale') ?>
            </div>
            <div class="col-md-4">
                <label for="code_postal" class="form-label">Code postal *</label>
                <input type="text" class="form-control <?= $cls('code_postal') ?>" id="code_postal" name="code_postal" value="<?= $val('code_postal') ?>" required autocomplete="postal-code">
                <?= $e('code_postal') ?>
            </div>
            <div class="col-md-8">
                <label for="ville" class="form-label">Ville *</label>
                <input type="text" class="form-control <?= $cls('ville') ?>" id="ville" name="ville" value="<?= $val('ville') ?>" required autocomplete="address-level2">
                <?= $e('ville') ?>
            </div>
            <div class="col-md-6">
                <label for="password" class="form-label">Mot de passe *</label>
                <input type="password" class="form-control <?= $cls('password') ?>" id="password" name="password" required autocomplete="new-password"
                       minlength="10" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{10,}"
                       aria-describedby="pwd-help">
                <div id="pwd-help" class="form-text">Au moins 10 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.</div>
                <?= $e('password') ?>
            </div>
            <div class="col-md-6">
                <label for="password_confirm" class="form-label">Confirmer le mot de passe *</label>
                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required autocomplete="new-password">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input <?= $cls('consentement_rgpd') ?>" type="checkbox" id="consentement_rgpd" name="consentement_rgpd" value="1" required>
                    <label class="form-check-label" for="consentement_rgpd">
                        J'accepte que mes données soient traitées conformément à la
                        <a href="/politique-confidentialite" target="_blank" rel="noopener">politique de confidentialité</a>. *
                    </label>
                    <?= $e('consentement_rgpd') ?>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-warning mt-4">Créer mon compte</button>
        <p class="mt-3">Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
    </form>
</section>
