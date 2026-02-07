<?php
$title = 'Installazione - Database';
$isAuthPage = true;
ob_start();
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-3">Configura database</h2>
                    <p class="text-muted">Inserisci i dati per il collegamento MySQL/MariaDB.</p>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="post" action="/install/database">
                        <input type="hidden" name="<?= htmlspecialchars($tokenName ?? '_token') ?>" value="<?= htmlspecialchars($csrf ?? '') ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Host</label>
                                <input type="text" name="db_host" class="form-control" value="<?= htmlspecialchars($values['db_host'] ?? '127.0.0.1') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Database</label>
                                <input type="text" name="db_name" class="form-control" value="<?= htmlspecialchars($values['db_name'] ?? 'opencmms') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Utente</label>
                                <input type="text" name="db_user" class="form-control" value="<?= htmlspecialchars($values['db_user'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="db_pass" class="form-control">
                            </div>
                        </div>
                        <button class="btn btn-primary mt-4">Salva e continua</button>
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
