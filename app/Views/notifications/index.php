<?php
$title = 'Notifiche - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Notifiche</h1>
        <p class="text-muted">Avvisi email e alert di manutenzione o stock minimo.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Ultimi alert</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Scorta minima raggiunta: Filtro HVAC</li>
                    <li class="list-group-item">Work order WO-2023-102 in scadenza</li>
                    <li class="list-group-item">Manutenzione programmata per Compressore 02</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Canali</h5>
                <p class="text-muted">Configura email SMTP o integrazioni esterne.</p>
                <div class="alert alert-info">Configurazione notifiche in sviluppo.</div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
