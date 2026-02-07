<?php
$title = 'Work Orders - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Work Orders</h1>
        <p class="text-muted">Pianifica, assegna e monitora le attività di manutenzione.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Nuovo work order</h5>
                <form method="post" action="/work-orders">
                    <input type="hidden" name="<?= htmlspecialchars($tokenName ?? '_token') ?>" value="<?= htmlspecialchars($csrf ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Codice</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Titolo</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrizione</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Priorità</label>
                        <select name="priority" class="form-select">
                            <option value="alta">Alta</option>
                            <option value="media" selected>Media</option>
                            <option value="bassa">Bassa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Data pianificata</label>
                        <input type="date" name="scheduled_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stato</label>
                        <select name="status" class="form-select">
                            <option value="aperto">Aperto</option>
                            <option value="in_corso">In corso</option>
                            <option value="chiuso">Chiuso</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">Salva work order</button>
                </form>
            </div>
        </div>
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="mb-3">Checklist & time tracking</h5>
                <p class="text-muted">Gestisci checklist e consuntivazione tempi lavoro per ogni WO.</p>
                <div class="alert alert-info">Modulo checklist predisposto nello schema SQL.</div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Elenco work order</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th>Codice</th>
                            <th>Titolo</th>
                            <th>Priorità</th>
                            <th>Stato</th>
                            <th>Data</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($workOrders as $workOrder): ?>
                            <tr>
                                <td><?= htmlspecialchars($workOrder['code']) ?></td>
                                <td><?= htmlspecialchars($workOrder['title']) ?></td>
                                <td>
                                    <?php
                                    $priority = strtolower($workOrder['priority']);
                                    $badge = match ($priority) {
                                        'alta' => 'badge-priority-high',
                                        'bassa' => 'badge-priority-low',
                                        default => 'badge-priority-medium',
                                    };
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= htmlspecialchars(ucfirst($workOrder['priority'])) ?></span>
                                </td>
                                <td><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $workOrder['status']))) ?></td>
                                <td><?= htmlspecialchars($workOrder['scheduled_date']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($workOrders)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Nessun work order pianificato.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="mb-3">Allegati e assegnazioni</h5>
                <p class="text-muted">Gestisci file, assegnazione tecnici e ricambi utilizzati.</p>
                <div class="alert alert-secondary">Modulo allegati predisposto nello schema SQL.</div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
