<?php
$title = 'Dashboard - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Dashboard CMMS</h1>
        <p class="text-muted">Panoramica operativa per <?= htmlspecialchars($user['name'] ?? 'Team') ?>.</p>
    </div>
    <div class="text-end">
        <span class="badge bg-success">Sistema online</span>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Asset gestiti</h5>
                <p class="display-6 mb-0"><?= (int) $assetCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Work order</h5>
                <p class="display-6 mb-0"><?= (int) $workOrderCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Ricambi</h5>
                <p class="display-6 mb-0"><?= (int) $sparePartCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Compliance SLA</h5>
                <p class="display-6 mb-0">98%</p>
            </div>
        </div>
    </div>
</div>
<div class="row g-4 mt-2">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="mb-3">Attività della settimana</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Ispezione HVAC - Sede centrale</li>
                    <li class="list-group-item">Lubrificazione linea di produzione A</li>
                    <li class="list-group-item">Verifica UPS data center</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="mb-3">KPI</h5>
                <div class="d-flex justify-content-between">
                    <span>MTTR</span>
                    <strong>2.4h</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>MTBF</span>
                    <strong>86h</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Backlog</span>
                    <strong>4</strong>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
