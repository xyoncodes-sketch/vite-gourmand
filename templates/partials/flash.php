<?php
use App\Core\Session;
use App\Core\View;
$types = ['success' => 'success', 'error' => 'danger', 'info' => 'info'];
$has = false;
foreach ($types as $type => $bs) {
    foreach ((array) Session::flash($type) as $msg) {
        $has = true; ?>
        <div class="alert alert-<?= $bs ?> alert-dismissible fade show container mt-3" role="alert">
            <?= View::e($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php }
}
