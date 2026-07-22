<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $old */ /** @var array $errors */
?>
<section class="container py-5" style="max-width:480px">
    <h1 class="h3 mb-4">Connexion</h1>

    <?php if (isset($errors['email'])): ?>
        <div class="alert alert-danger" role="alert"><?= View::e($errors['email']) ?></div>
    <?php endif; ?>

    <form action="/connexion" method="post" novalidate>
        <?= Csrf::field() ?>
        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= View::e($old['email'] ?? '') ?>" required autocomplete="email">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-warning w-100">Se connecter</button>
    </form>
    <p class="mt-3 mb-1"><a href="/mot-de-passe-oublie">Mot de passe oublié ?</a></p>
    <p>Pas encore de compte ? <a href="/inscription">Créer un compte</a></p>
</section>
