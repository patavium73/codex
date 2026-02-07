<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Asset;
use App\Models\SparePart;
use App\Models\WorkOrder;

/**
 * Dashboard principale.
 */
final class DashboardController extends Controller
{
    private Asset $assets;
    private WorkOrder $workOrders;
    private SparePart $spareParts;

    public function __construct($view, $config, Asset $assets, WorkOrder $workOrders, SparePart $spareParts)
    {
        parent::__construct($view, $config);
        $this->assets = $assets;
        $this->workOrders = $workOrders;
        $this->spareParts = $spareParts;
    }

    public function index(): void
    {
        $this->view->render('dashboard/index', [
            'user' => Auth::user(),
            'assetCount' => count($this->assets->all()),
            'workOrderCount' => count($this->workOrders->all()),
            'sparePartCount' => count($this->spareParts->all()),
        ]);
    }
}
