<?php
use App\Core\Csrf;
use App\Core\View;
/** @var array $order */ /** @var array $history */ /** @var array $labels */ /** @var array $next */
$isFinal = in_array($order['statut'], ['terminee', 'annulee'], true);
$canSetLoan = in_array($order['statut'], ['accepte', 'en_preparation', 'en_cours_livraison'], true);
?>
<?= View::capture('partials/staff_nav', ['active' => 'orders']) ?>
<section class="container pb-5" style="max-width:900px">
    <nav class="mb-3"><a href="/employe/commandes">&larr; Toutes les commandes</a></nav>
    <h1 class="h3">Commande n°<?= (int) $order['id'] ?> <span class="badge text-bg-info align-middle"><?= View::e($labels[$order['statut']]) ?></span></h1>

    <div class="row g-4">
        <div class="col-md-6">
            <h2 class="h6">Client</h2>
            <ul class="list-unstyled small">
                <li><?= View::e($order['prenom'] . ' ' . $order['nom']) ?></li>
                <li><?= View::e($order['email']) ?></li>
                <li><?= View::e($order['gsm']) ?></li>
            </ul>
            <h2 class="h6">Livraison</h2>
            <ul class="list-unstyled small">
                <li><?= View::e($order['adresse_livraison']) ?>, <?= View::e($order['code_postal_livraison']) ?> <?= View::e($order['ville_livraison']) ?></li>
                <li><?= View::e(date('d/m/Y', strtotime($order['date_livraison']))) ?> à <?= View::e(substr($order['heure_livraison'], 0, 5)) ?></li>
                <li>Matériel prêté : <strong><?= (int) $order['pret_materiel'] ? 'Oui' : 'Non' ?></strong></li>
            </ul>
        </div>
        <div class="col-md-6">
            <h2 class="h6">Détails</h2>
            <ul class="list-unstyled small">
                <li>Menu : <?= View::e($order['menu_titre']) ?> (<?= (int) $order['nb_personnes'] ?> pers.)</li>
                <li>Total : <strong><?= number_format((float) $order['prix_total'], 2, ',', ' ') ?> €</strong></li>
            </ul>
        </div>
    </div>

    <!-- Changement de statut -->
    <?php if (!$isFinal): ?>
    <div class="card my-4">
        <div class="card-body">
            <h2 class="h5">Faire évoluer la commande</h2>
            <?php if (!empty($next)): ?>
                <form action="/employe/commandes/<?= (int) $order['id'] ?>/statut" method="post" class="row g-2 align-items-end">
                    <?= Csrf::field() ?>
                    <div class="col-auto">
                        <label for="statut" class="form-label">Nouveau statut</label>
                        <select class="form-select" id="statut" name="statut" required>
                            <?php foreach ($next as $s): ?><option value="<?= $s ?>"><?= View::e($labels[$s]) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <?php if ($canSetLoan): ?>
                    <div class="col-auto">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" id="pret" name="pret_materiel" value="1" <?= (int) $order['pret_materiel'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="pret">Matériel prêté</label>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-auto"><button class="btn btn-primary">Valider</button></div>
                </form>
                <p class="small text-muted mt-2">Le passage en « attente du retour de matériel » envoie automatiquement un e-mail au client (frais de retour au-delà du délai).</p>
            <?php else: ?>
                <p class="text-muted mb-0">Aucune transition disponible.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Annulation (contact obligatoire) -->
    <div class="card border-danger my-4">
        <div class="card-body">
            <h2 class="h5 text-danger">Annuler la commande</h2>
            <p class="small">Un employé ne peut pas annuler sans avoir contacté le client. Précisez la méthode et le motif.</p>
            <form action="/employe/commandes/<?= (int) $order['id'] ?>/annuler" method="post" class="row g-2"
                  onsubmit="return confirm('Confirmer l\'annulation après contact du client ?');">
                <?= Csrf::field() ?>
                <div class="col-md-3">
                    <label for="contact_methode" class="form-label">Contact via</label>
                    <select class="form-select" id="contact_methode" name="contact_methode" required>
                        <option value="">—</option>
                        <option value="gsm">Téléphone</option>
                        <option value="email">E-mail</option>
                    </select>
                </div>
                <div class="col-md-7">
                    <label for="contact_motif" class="form-label">Motif</label>
                    <input type="text" class="form-control" id="contact_motif" name="contact_motif" required>
                </div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-danger w-100">Annuler</button></div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <h2 class="h5 mt-4">Historique des statuts</h2>
    <ol class="list-group list-group-numbered">
        <?php foreach ($history as $h): ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?= View::e($labels[$h['statut']] ?? $h['statut']) ?><?php if ($h['commentaire']): ?> <span class="text-muted small">— <?= View::e($h['commentaire']) ?></span><?php endif; ?></span>
                <span class="text-muted small"><?= View::e(date('d/m/Y H:i', strtotime($h['date_changement']))) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
