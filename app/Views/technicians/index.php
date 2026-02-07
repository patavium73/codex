<?php
$title = 'Tecnici - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Gestione Tecnici</h1>
        <p class="text-muted">Profili tecnici, competenze e calendario interventi.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Tecnici disponibili</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Mario Rossi - HVAC, Elettrico</li>
                    <li class="list-group-item">Laura Bianchi - Meccanica</li>
                    <li class="list-group-item">Davide Conti - Sistemi IT</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Calendario interventi</h5>
                <p class="text-muted">Collega i work order ai tecnici per ottimizzare la pianificazione.</p>
                <div class="alert alert-info">Integrazione calendario in sviluppo.</div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
