<?php
$title = 'Report - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Report & KPI</h1>
        <p class="text-muted">Analisi costi manutenzione, KPI e export dati.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">KPI principali</h5>
                <div class="d-flex justify-content-between">
                    <span>MTTR medio</span>
                    <strong>2.4h</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>MTBF medio</span>
                    <strong>86h</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Costo mensile</span>
                    <strong>€ 12.450</strong>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Export dati</h5>
                <p class="text-muted">Esporta dati in PDF o Excel per analisi avanzate.</p>
                <button class="btn btn-outline-primary me-2">Export PDF</button>
                <button class="btn btn-outline-secondary">Export Excel</button>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
