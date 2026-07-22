<?php
use App\Core\Auth;
use App\Core\View;
$user = Auth::user();
?>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Navigation principale">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Vite&nbsp;&amp;&nbsp;Gourmand</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#nav-principal" aria-controls="nav-principal"
                    aria-expanded="false" aria-label="Afficher ou masquer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav-principal">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="/menus">Nos menus</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                </ul>
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <?php if ($user): ?>
                        <?php if (Auth::is(Auth::ROLE_ADMIN)): ?>
                            <li class="nav-item"><a class="nav-link" href="/admin">Administration</a></li>
                        <?php elseif (Auth::is(Auth::ROLE_STAFF)): ?>
                            <li class="nav-item"><a class="nav-link" href="/employe">Espace employé</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="/mon-compte">Bonjour, <?= View::e($user['prenom']) ?></a></li>
                        <li class="nav-item">
                            <form action="/deconnexion" method="post" class="d-inline">
                                <?= App\Core\Csrf::field() ?>
                                <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/connexion">Connexion</a></li>
                        <li class="nav-item"><a class="btn btn-warning btn-sm ms-lg-2" href="/inscription">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
