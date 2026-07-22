<?php
/** @var string $content */
/** @var string $title */
use App\Core\View;
$pageTitle = isset($title) ? $title . ' — Vite & Gourmand' : 'Vite & Gourmand';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Vite & Gourmand — traiteur événementiel à Bordeaux. Commandez vos menus en ligne.">
    <title><?= View::e($pageTitle) ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          crossorigin="anonymous">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <a class="visually-hidden-focusable p-2" href="#contenu-principal">Aller au contenu principal</a>
    <?= View::capture('partials/header') ?>

    <main id="contenu-principal" class="flex-grow-1">
        <?= View::capture('partials/flash') ?>
        <?= $content ?>
    </main>

    <?= View::capture('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous"></script>
    <script src="/assets/js/app.js" defer></script>
</body>
</html>
