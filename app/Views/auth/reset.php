<?php
$title = 'Reset password - OpenCMMS';
$isAuthPage = true;
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-3">Reset password</h2>
                    <p class="text-muted">Inserisci token e nuova password.</p>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="post" action="/reset">
                        <input type="hidden" name="<?= htmlspecialchars($tokenName ?? '_token') ?>" value="<?= htmlspecialchars($csrf ?? '') ?>">
                        <div class="mb-3">
                            <label class="form-label">Token</label>
                            <input type="text" name="token" class="form-control" required value="<?= htmlspecialchars($token ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nuova password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Aggiorna password</button>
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
