<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\WorkOrder;

/**
 * Gestione work order e pianificazione.
 */
final class WorkOrdersController extends Controller
{
    private WorkOrder $workOrders;

    public function __construct($view, $config, WorkOrder $workOrders)
    {
        parent::__construct($view, $config);
        $this->workOrders = $workOrders;
    }

    public function index(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        $this->view->render('work_orders/index', [
            'workOrders' => $this->workOrders->all(),
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
        ]);
    }

    public function store(): void
    {
        if (!Auth::can('workorders.manage')) {
            http_response_code(403);
            echo 'Permessi insufficienti.';
            return;
        }

        $tokenName = $this->config['security']['csrf_token_name'];
        if (!Csrf::validate($tokenName, $_POST[$tokenName] ?? null)) {
            http_response_code(400);
            echo 'Token CSRF non valido.';
            return;
        }

        $this->workOrders->create([
            'code' => trim($_POST['code'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'priority' => $_POST['priority'] ?? 'media',
            'status' => $_POST['status'] ?? 'aperto',
            'scheduled_date' => $_POST['scheduled_date'] ?? date('Y-m-d'),
        ]);

        $this->redirect('/work-orders');
    }
}
