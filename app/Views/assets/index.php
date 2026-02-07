<?php
$title = 'Asset - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Asset</h1>
        <p class="text-muted">Gestione anagrafiche, gerarchia e documentazione asset.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Nuovo asset</h5>
                <form method="post" action="/assets">
                    <input type="hidden" name="<?= htmlspecialchars($tokenName ?? '_token') ?>" value="<?= htmlspecialchars($csrf ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Asset Tag</label>
                        <input type="text" name="asset_tag" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ubicazione</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stato</label>
                        <select name="status" class="form-select">
                            <option value="operativo">Operativo</option>
                            <option value="fermo">Fermo</option>
                            <option value="manutenzione">In manutenzione</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">Salva asset</button>
                </form>
            </div>
        </div>
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="mb-3">Gerarchia asset</h5>
                <p class="text-muted">Crea relazioni parent-child per linee e sottosistemi.</p>
                <div class="alert alert-info">Gestione gerarchia in sviluppo.</div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Registro asset</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th>Tag</th>
                            <th>Nome</th>
                            <th>Ubicazione</th>
                            <th>Stato</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($assets as $asset): ?>
                            <tr>
                                <td><?= htmlspecialchars($asset['asset_tag']) ?></td>
                                <td><?= htmlspecialchars($asset['name']) ?></td>
                                <td><?= htmlspecialchars($asset['location']) ?></td>
                                <td><?= htmlspecialchars(ucfirst($asset['status'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($assets)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Nessun asset registrato.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="mb-3">Storico manutenzioni & documenti</h5>
                <p class="text-muted">Allega documenti, immagini e QR code per ogni asset.</p>
                <div class="alert alert-secondary">Modulo allegati predisposto nello schema SQL.</div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
