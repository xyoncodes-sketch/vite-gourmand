<?php
use App\Core\Csrf;
use App\Core\View;
/** @var bool $invalid */ /** @var string $token */ /** @var array $errors */
?>
<section class="container py-5" style="max-width:480px">
    <h1 class="h3 mb-4">Réinitialiser le mot de passe</h1>

    <?php if ($invalid): ?>
        <div class="alert alert-danger" role="alert">
            Ce lien de réinitialisation est invalide ou a expiré.
        </div>
        <p><a href="/mot-de-passe-oublie">Demander un nouveau lien</a></p>
    <?php else: ?>
        <form action="/reinitialiser-mot-de-passe" method="post" novalidate>
            <?= Csrf::field() ?>
            <input type="hidden" name="token" value="<?= View::e($token) ?>">
            <div class="mb-3">
                <label for="password" class="form-label">Nouveau mot de passe</label>
                <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                       id="password" name="password" required autocomplete="new-password"
                       minlength="10" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{10,}">
                <div class="form-text">Au moins 10 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.</div>
                <?php if (isset($errors['password'])): ?>
                    <div class="invalid-feedback d-block"><?= View::e($errors['password']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-warning">Mettre à jour</button>
        </form>
    <?php endif; ?>
</section>
