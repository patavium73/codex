<?php

declare(strict_types=1);

use App\Core\Autoloader;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Controllers\AssetsController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\InstallController;
use App\Controllers\NotificationsController;
use App\Controllers\ReportsController;
use App\Controllers\SchedulesController;
use App\Controllers\SparePartsController;
use App\Controllers\TechniciansController;
use App\Controllers\WorkOrdersController;
use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\SparePart;
use App\Models\User;
use App\Models\WorkOrder;
use PDOException;

require __DIR__ . '/../app/Core/Autoloader.php';

Autoloader::register();

$config = require __DIR__ . '/../config/config.php';

session_name($config['security']['session_name']);
session_start();

$cookieParams = session_get_cookie_params();
setcookie(session_name(), session_id(), [
    'expires' => time() + 3600,
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);

date_default_timezone_set($config['app']['timezone']);

$view = new View(__DIR__ . '/../app/Views');
$router = new Router();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$publicPaths = ['/login', '/register', '/forgot', '/reset'];
$installPaths = ['/install', '/install/database', '/install/admin', '/install/complete'];

$db = null;
try {
    $db = Database::getInstance($config['db']);
} catch (PDOException $exception) {
    if (!in_array($path, $installPaths, true)) {
        header('Location: /install');
        exit;
    }
}

$installController = new InstallController($view, $config);
$router->get('/install', [$installController, 'requirements']);
$router->get('/install/database', [$installController, 'database']);
$router->post('/install/database', [$installController, 'database']);
$router->get('/install/admin', [$installController, 'admin']);
$router->post('/install/admin', [$installController, 'admin']);
$router->get('/install/complete', [$installController, 'complete']);

if ($db !== null) {
    $activity = new ActivityLog($db);
    $authController = new AuthController($view, $config, new User($db), $activity);
    $dashboardController = new DashboardController($view, $config, new Asset($db), new WorkOrder($db), new SparePart($db));
    $assetsController = new AssetsController($view, $config, new Asset($db));
    $workOrdersController = new WorkOrdersController($view, $config, new WorkOrder($db));
    $sparePartsController = new SparePartsController($view, $config, new SparePart($db));
    $techniciansController = new TechniciansController($view, $config);
    $schedulesController = new SchedulesController($view, $config);
    $reportsController = new ReportsController($view, $config);
    $notificationsController = new NotificationsController($view, $config);

    $router->get('/login', [$authController, 'showLogin']);
    $router->post('/login', [$authController, 'login']);
    $router->get('/register', [$authController, 'showRegister']);
    $router->post('/register', [$authController, 'register']);
    $router->get('/forgot', [$authController, 'showForgot']);
    $router->post('/forgot', [$authController, 'sendReset']);
    $router->get('/reset', [$authController, 'showReset']);
    $router->post('/reset', [$authController, 'reset']);
    $router->get('/logout', [$authController, 'logout']);

    $router->get('/', [$dashboardController, 'index']);
    $router->get('/assets', [$assetsController, 'index']);
    $router->post('/assets', [$assetsController, 'store']);
    $router->get('/work-orders', [$workOrdersController, 'index']);
    $router->post('/work-orders', [$workOrdersController, 'store']);
    $router->get('/spare-parts', [$sparePartsController, 'index']);
    $router->post('/spare-parts', [$sparePartsController, 'store']);
    $router->get('/technicians', [$techniciansController, 'index']);
    $router->get('/schedules', [$schedulesController, 'index']);
    $router->get('/reports', [$reportsController, 'index']);
    $router->get('/notifications', [$notificationsController, 'index']);
}

if (!Auth::check() && !in_array($path, array_merge($publicPaths, $installPaths), true)) {
    header('Location: /login');
    exit;
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
