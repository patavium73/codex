<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Dashboard reportistica e KPI.
 */
final class ReportsController extends Controller
{
    public function index(): void
    {
        $this->view->render('reports/index');
    }
}
