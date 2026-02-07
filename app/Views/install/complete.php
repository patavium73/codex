<?php
$title = 'Installazione completata';
$isAuthPage = true;
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-3">Installazione completata</h2>
                    <p class="text-muted">OpenCMMS è pronto. Puoi accedere con l'account amministratore creato.</p>
                    <a href="/login" class="btn btn-primary">Vai al login</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
