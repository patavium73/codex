<?php
$title = 'Registrazione - OpenCMMS';
$isAuthPage = true;
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-3">Crea account</h2>
                    <p class="text-muted">Registrazione utenti con ruoli predefiniti.</p>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="post" action="/register">
                        <input type="hidden" name="_token" value="<?= htmlspecialchars($csrf ?? '') ?>">
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ruolo</label>
                            <select name="role" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="manager">Manager</option>
                                <option value="technician">Tecnico</option>
                                <option value="viewer" selected>Visualizzatore</option>
                            </select>
                        </div>
                        <button class="btn btn-primary w-100">Registra</button>
                    </form>
                    <div class="mt-3 text-muted small">
                        Hai già un account? <a href="/login">Accedi</a>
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
