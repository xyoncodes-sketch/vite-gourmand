<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $old */ /** @var array $errors */
$err = fn(string $f) => isset($errors[$f]) ? '<div class="invalid-feedback d-block">' . View::e($errors[$f]) . '</div>' : '';
$val = fn(string $f) => View::e($old[$f] ?? '');
?>
<section class="container py-5" style="max-width:640px">
    <h1 class="h3 mb-4">Contactez-nous</h1>
    <form action="/contact" method="post" novalidate>
        <?= Csrf::field() ?>
        <div class="mb-3">
            <label for="titre" class="form-label">Titre *</label>
            <input type="text" class="form-control" id="titre" name="titre" value="<?= $val('titre') ?>" required>
            <?= $err('titre') ?>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Votre e-mail *</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= $val('email') ?>" required>
            <?= $err('email') ?>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Message *</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?= $val('description') ?></textarea>
            <?= $err('description') ?>
        </div>
        <button type="submit" class="btn btn-warning">Envoyer</button>
    </form>
</section>
