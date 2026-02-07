<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Gestione tecnici e competenze.
 */
final class TechniciansController extends Controller
{
    public function index(): void
    {
        $this->view->render('technicians/index');
    }
}
