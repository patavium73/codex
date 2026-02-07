<?php
$title = 'Magazzino ricambi - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Magazzino Ricambi</h1>
        <p class="text-muted">Gestione ricambi, scorte e movimenti.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Nuovo ricambio</h5>
                <form method="post" action="/spare-parts">
                    <input type="hidden" name="<?= htmlspecialchars($tokenName ?? '_token') ?>" value="<?= htmlspecialchars($csrf ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Codice</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantità</label>
                        <input type="number" name="stock_quantity" class="form-control" min="0" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Scorta minima</label>
                        <input type="number" name="minimum_stock" class="form-control" min="0" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Posizione</label>
                        <input type="text" name="location" class="form-control">
                    </div>
                    <button class="btn btn-primary w-100">Salva ricambio</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Ricambi disponibili</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th>Codice</th>
                            <th>Nome</th>
                            <th>Quantità</th>
                            <th>Minimo</th>
                            <th>Posizione</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($parts as $part): ?>
                            <tr>
                                <td><?= htmlspecialchars($part['code']) ?></td>
                                <td><?= htmlspecialchars($part['name']) ?></td>
                                <td><?= (int) $part['stock_quantity'] ?></td>
                                <td><?= (int) $part['minimum_stock'] ?></td>
                                <td><?= htmlspecialchars($part['location'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($parts)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Nessun ricambio disponibile.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
