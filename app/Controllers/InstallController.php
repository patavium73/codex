<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\User;
use PDO;
use PDOException;

/**
 * Wizard di installazione guidata.
 */
final class InstallController extends Controller
{
    public function requirements(): void
    {
        $checks = [
            'PHP 8+' => PHP_VERSION_ID >= 80000,
            'PDO MySQL' => extension_loaded('pdo_mysql'),
            'OpenSSL' => extension_loaded('openssl'),
            'Directory config writable' => is_writable(__DIR__ . '/../../config'),
        ];

        $this->view->render('install/step1', [
            'checks' => $checks,
        ]);
    }

    public function database(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->view->render('install/step2', [
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        if (!Csrf::validate($tokenName, $_POST[$tokenName] ?? null)) {
            http_response_code(400);
            echo 'Token CSRF non valido.';
            return;
        }

        $values = [
            'db_host' => trim($_POST['db_host'] ?? ''),
            'db_name' => trim($_POST['db_name'] ?? ''),
            'db_user' => trim($_POST['db_user'] ?? ''),
            'db_pass' => $_POST['db_pass'] ?? '',
        ];

        if (in_array('', $values, true)) {
            $this->view->render('install/step2', [
                'error' => 'Compila tutti i campi obbligatori.',
                'values' => $values,
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        try {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $values['db_host'], $values['db_name']);
            $pdo = new PDO($dsn, $values['db_user'], $values['db_pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');
            if ($schema !== false) {
                $pdo->exec($schema);
            }
        } catch (PDOException $exception) {
            $this->view->render('install/step2', [
                'error' => 'Connessione o import SQL falliti: ' . $exception->getMessage(),
                'values' => $values,
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        $configFile = __DIR__ . '/../../config/config.php';
        $config = require $configFile;
        $config['db']['host'] = $values['db_host'];
        $config['db']['database'] = $values['db_name'];
        $config['db']['username'] = $values['db_user'];
        $config['db']['password'] = $values['db_pass'];

        $configExport = var_export($config, true);
        file_put_contents($configFile, "<?php\n\nreturn {$configExport};\n");

        $this->redirect('/install/admin');
    }

    public function admin(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->view->render('install/step3', [
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        if (!Csrf::validate($tokenName, $_POST[$tokenName] ?? null)) {
            http_response_code(400);
            echo 'Token CSRF non valido.';
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $this->view->render('install/step3', [
                'error' => 'Compila tutti i campi richiesti.',
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        $db = Database::getInstance($this->config['db']);
        $users = new User($db);
        $users->create([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'admin',
        ]);

        $this->redirect('/install/complete');
    }

    public function complete(): void
    {
        $this->view->render('install/complete');
    }
}
