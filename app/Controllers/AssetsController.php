<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Asset;

/**
 * Gestione asset.
 */
final class AssetsController extends Controller
{
    private Asset $assets;

    public function __construct($view, $config, Asset $assets)
    {
        parent::__construct($view, $config);
        $this->assets = $assets;
    }

    public function index(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        $this->view->render('assets/index', [
            'assets' => $this->assets->all(),
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
        ]);
    }

    public function store(): void
    {
        if (!Auth::can('assets.manage')) {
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

        $this->assets->create([
            'asset_tag' => trim($_POST['asset_tag'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'location' => trim($_POST['location'] ?? ''),
            'status' => $_POST['status'] ?? 'operativo',
        ]);

        $this->redirect('/assets');
    }
}
