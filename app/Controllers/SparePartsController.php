<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\SparePart;

/**
 * Controller per magazzino ricambi.
 */
final class SparePartsController extends Controller
{
    private SparePart $parts;

    public function __construct($view, $config, SparePart $parts)
    {
        parent::__construct($view, $config);
        $this->parts = $parts;
    }

    public function index(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        $this->view->render('spare_parts/index', [
            'parts' => $this->parts->all(),
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
        ]);
    }

    public function store(): void
    {
        if (!Auth::can('spares.manage')) {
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

        $this->parts->create([
            'code' => trim($_POST['code'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'stock_quantity' => (int) ($_POST['stock_quantity'] ?? 0),
            'minimum_stock' => (int) ($_POST['minimum_stock'] ?? 0),
            'location' => trim($_POST['location'] ?? ''),
        ]);

        $this->redirect('/spare-parts');
    }
}
