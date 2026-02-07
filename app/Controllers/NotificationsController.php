<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Gestione notifiche.
 */
final class NotificationsController extends Controller
{
    public function index(): void
    {
        $this->view->render('notifications/index');
    }
}
