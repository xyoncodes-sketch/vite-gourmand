<?php
use App\Core\View;
/** @var float $fee */ /** @var int $days */ /** @var float $baseFee */ /** @var float $perKm */ /** @var string $freeCity */
$eur = fn(float $n) => number_format($n, 2, ',', ' ') . ' €';
?>
<section class="container py-5" style="max-width:820px">
    <h1 class="h3 mb-4">Conditions générales de vente (CGV)</h1>

    <h2 class="h5 mt-4">Article 1 — Objet</h2>
    <p>Les présentes conditions régissent les ventes de prestations de traiteur réalisées par
    Vite &amp; Gourmand auprès de ses clients.</p>

    <h2 class="h5 mt-4">Article 2 — Commandes</h2>
    <p>Toute commande implique l'acceptation des présentes CGV. Le nombre de convives ne peut être
    inférieur au minimum indiqué pour chaque menu.</p>

    <h2 class="h5 mt-4">Article 3 — Prix et livraison</h2>
    <p>Les prix sont indiqués par personne. La livraison est <strong>offerte à <?= View::e($freeCity) ?></strong>.
    En dehors de <?= View::e($freeCity) ?>, des frais de livraison de <strong><?= $eur($baseFee) ?></strong>
    majorés de <strong><?= $eur($perKm) ?> par kilomètre</strong> parcouru s'appliquent. Une remise de
    <strong>10 %</strong> est accordée lorsque la commande dépasse d'au moins 5 personnes le minimum du menu.</p>

    <h2 class="h5 mt-4">Article 4 — Annulation et modification</h2>
    <p>Le client peut annuler ou modifier sa commande tant qu'elle n'a pas été acceptée par nos équipes.
    Le choix du menu n'est pas modifiable après validation de la commande.</p>

    <h2 class="h5 mt-4">Article 5 — Prêt de matériel</h2>
    <p class="border-start border-4 border-warning ps-3">
    Lorsque du matériel (vaisselle, mobilier, etc.) est prêté dans le cadre d'une prestation, le client
    s'engage à le restituer en bon état. <strong>À défaut de restitution dans un délai de
    <?= $days ?> jours ouvrés</strong> après la livraison, une somme forfaitaire de
    <strong><?= $eur($fee) ?></strong> sera facturée au client. Le client doit contacter l'entreprise
    pour organiser le retour du matériel.</p>

    <h2 class="h5 mt-4">Article 6 — Paiement</h2>
    <p>Le paiement s'effectue selon les modalités convenues lors de la commande.</p>

    <h2 class="h5 mt-4">Article 7 — Réclamations</h2>
    <p>Toute réclamation peut être adressée via notre <a href="/contact">formulaire de contact</a>.</p>
</section>
