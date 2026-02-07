<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Gestione manutenzione programmata.
 */
final class SchedulesController extends Controller
{
    public function index(): void
    {
        $this->view->render('schedules/index');
    }
}
