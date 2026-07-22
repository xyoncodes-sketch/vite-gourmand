<?php
use App\Core\View;
use App\Models\Reference;
// Opening hours loaded from the `horaire` table (traceability item #3).
$horaires = [];
try { $horaires = Reference::horaires(); } catch (\Throwable $e) { /* DB not ready */ }
$fmt = static function (?string $t): string {
    return $t ? substr($t, 0, 5) : '';
};
?>
<footer class="bg-dark text-light mt-5 py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h2 class="h5">Vite &amp; Gourmand</h2>
                <p class="mb-1">Traiteur événementiel à Bordeaux.</p>
                <p class="mb-0 small text-secondary">Des plats faits maison, livrés partout en Gironde.</p>
            </div>
            <div class="col-md-4">
                <h2 class="h5">Horaires d'ouverture</h2>
                <?php if ($horaires): ?>
                    <ul class="list-unstyled small mb-0">
                        <?php foreach ($horaires as $h): ?>
                            <li>
                                <span class="text-capitalize"><?= View::e($h['jour']) ?></span> :
                                <?php if ((int) $h['ferme'] === 1): ?>
                                    Fermé
                                <?php else: ?>
                                    <?= $fmt($h['heure_ouverture']) ?> &ndash; <?= $fmt($h['heure_fermeture']) ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="small mb-0">Du lundi au dimanche.</p>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <h2 class="h5">Informations</h2>
                <ul class="list-unstyled small mb-0">
                    <li><a class="link-light" href="/mentions-legales">Mentions légales</a></li>
                    <li><a class="link-light" href="/cgv">Conditions générales de vente (CGV)</a></li>
                    <li><a class="link-light" href="/contact">Nous contacter</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center small mb-0 text-secondary">
            &copy; <?= date('Y') ?> Vite &amp; Gourmand. Tous droits réservés.
        </p>
    </div>
</footer>
