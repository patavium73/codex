<?php
$title = 'Installazione - Requisiti';
$isAuthPage = true;
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-3">Wizard di installazione</h2>
                    <p class="text-muted">Verifica requisiti server e permessi di scrittura.</p>
                    <ul class="list-group mb-4">
                        <?php foreach ($checks as $label => $passed): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= htmlspecialchars($label) ?></span>
                                <span class="badge <?= $passed ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $passed ? 'OK' : 'KO' ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <form method="post" action="/install/database">
                        <button class="btn btn-primary">Prosegui</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
