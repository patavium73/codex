<?php
$title = 'Recupero password - OpenCMMS';
$isAuthPage = true;
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-3">Recupera password</h2>
                    <p class="text-muted">Inserisci l'email per ricevere il token di reset.</p>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
                    <form method="post" action="/forgot">
                        <input type="hidden" name="<?= htmlspecialchars($tokenName ?? '_token') ?>" value="<?= htmlspecialchars($csrf ?? '') ?>">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Invia reset</button>
                    </form>
                    <div class="mt-3">
                        <a href="/login">Torna al login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
