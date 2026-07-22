<?php
use App\Core\Csrf;
/** @var bool $sent */
?>
<section class="container py-5" style="max-width:480px">
    <h1 class="h3 mb-4">Mot de passe oublié</h1>

    <?php if ($sent): ?>
        <div class="alert alert-info" role="alert">
            Si un compte est associé à cette adresse, un e-mail contenant un lien de
            réinitialisation vient d'être envoyé. Pensez à vérifier vos spams.
        </div>
        <p><a href="/connexion">Retour à la connexion</a></p>
    <?php else: ?>
        <p>Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>
        <form action="/mot-de-passe-oublie" method="post" novalidate>
            <?= Csrf::field() ?>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" class="form-control" id="email" name="email" required autocomplete="email">
            </div>
            <button type="submit" class="btn btn-warning">Envoyer le lien</button>
        </form>
    <?php endif; ?>
</section>
