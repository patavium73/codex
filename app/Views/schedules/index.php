<?php
$title = 'Scheduler - OpenCMMS';
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Manutenzione Programmata</h1>
        <p class="text-muted">Gestione ricorrenze e generazione automatica work order.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Piani attivi</h5>
                <table class="table">
                    <thead>
                    <tr>
                        <th>Asset</th>
                        <th>Frequenza</th>
                        <th>Prossima data</th>
                        <th>Stato</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Chiller 01</td>
                        <td>Mensile</td>
                        <td>15/11/2023</td>
                        <td><span class="badge bg-success">Attivo</span></td>
                    </tr>
                    <tr>
                        <td>Linea produzione A</td>
                        <td>Settimanale</td>
                        <td>08/11/2023</td>
                        <td><span class="badge bg-warning">In revisione</span></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Reminder</h5>
                <p class="text-muted">Invio automatico notifiche e promemoria per scadenze imminenti.</p>
                <div class="alert alert-info">Scheduler attivo: integrazione con cron o task manager.</div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/app.php';
?>
