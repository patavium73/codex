<?php
$title = 'Login - OpenCMMS';
$isAuthPage = true;
$isAuthPage = true;
$content = '';
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-3">Benvenuto in OpenCMMS</h2>
                    <p class="text-muted">Accedi per gestire manutenzioni, asset e work order.</p>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="post" action="/login">
                        <input type="hidden" name="<?= htmlspecialchars($tokenName ?? '_token') ?>" value="<?= htmlspecialchars($csrf ?? '') ?>">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Accedi</button>
                    </form>
                    <div class="mt-3 text-muted small">
                        Demo: admin@opencmms.local / password
                    </div>
                    <div class="mt-3">
                        <a href="/register" class="me-2">Registrati</a>
                        <a href="/forgot">Password dimenticata?</a>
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
