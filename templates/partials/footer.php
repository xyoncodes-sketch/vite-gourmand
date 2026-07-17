<?php
// Opening hours will be loaded from the `horaire` table in Phase 5.
// The footer structure (hours + legal links) satisfies traceability item #3.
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
                <ul class="list-unstyled small mb-0">
                    <li>Lundi&ndash;Vendredi : 9h00 &ndash; 19h00</li>
                    <li>Samedi : 9h00 &ndash; 18h00</li>
                    <li>Dimanche : 10h00 &ndash; 15h00</li>
                </ul>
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
