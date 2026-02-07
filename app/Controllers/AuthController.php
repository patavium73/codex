<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ActivityLog;
use App\Models\User;

/**
 * Controller autenticazione: login, registrazione e recupero password.
 */
final class AuthController extends Controller
{
    private User $users;
    private ActivityLog $activity;

    public function __construct($view, $config, User $users, ActivityLog $activity)
    {
        parent::__construct($view, $config);
        $this->users = $users;
        $this->activity = $activity;
    }

    public function showLogin(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        $this->view->render('auth/login', [
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
        ]);
    }

    public function showRegister(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        $this->view->render('auth/register', [
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
        ]);
    }

    public function register(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        if (!Csrf::validate($tokenName, $_POST[$tokenName] ?? null)) {
            http_response_code(400);
            echo 'Token CSRF non valido.';
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'viewer';

        if ($name === '' || $email === '' || $password === '') {
            $this->view->render('auth/register', [
                'error' => 'Compila tutti i campi richiesti.',
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        if ($this->users->findByEmail($email)) {
            $this->view->render('auth/register', [
                'error' => 'Email già registrata.',
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        $userId = $this->users->create([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);

        $this->activity->record($userId, 'user_registered', 'Registrazione nuovo utente');
        $this->redirect('/login');
    }

    public function login(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        if (!Csrf::validate($tokenName, $_POST[$tokenName] ?? null)) {
            http_response_code(400);
            echo 'Token CSRF non valido.';
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = $this->users->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->view->render('auth/login', [
                'error' => 'Credenziali non valide.',
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        $permissions = $this->users->permissionsForUser((int) $user['id']);
        Auth::login($user, $permissions);
        $this->activity->record((int) $user['id'], 'login', 'Accesso al sistema');
        Csrf::regenerate($tokenName);
        $this->redirect('/');
    }

    public function showForgot(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        $this->view->render('auth/forgot', [
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
        ]);
    }

    public function sendReset(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        if (!Csrf::validate($tokenName, $_POST[$tokenName] ?? null)) {
            http_response_code(400);
            echo 'Token CSRF non valido.';
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $user = $this->users->findByEmail($email);
        if (!$user) {
            $this->view->render('auth/forgot', [
                'error' => 'Email non trovata.',
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
            ]);
            return;
        }

        $token = bin2hex(random_bytes(32));
        $this->users->storePasswordReset((int) $user['id'], $token);
        $this->activity->record((int) $user['id'], 'password_reset_requested', 'Richiesta reset password');

        $this->view->render('auth/forgot', [
            'success' => 'Reset inviato. Usa il token demo: ' . $token,
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
        ]);
    }

    public function showReset(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        $this->view->render('auth/reset', [
            'csrf' => Csrf::token($tokenName),
            'tokenName' => $tokenName,
            'token' => $_GET['token'] ?? '',
        ]);
    }

    public function reset(): void
    {
        $tokenName = $this->config['security']['csrf_token_name'];
        if (!Csrf::validate($tokenName, $_POST[$tokenName] ?? null)) {
            http_response_code(400);
            echo 'Token CSRF non valido.';
            return;
        }

        $token = trim($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $reset = $this->users->findResetByToken($token);

        if (!$reset || $password === '') {
            $this->view->render('auth/reset', [
                'error' => 'Token non valido o password mancante.',
                'csrf' => Csrf::token($tokenName),
                'tokenName' => $tokenName,
                'token' => $token,
            ]);
            return;
        }

        $this->users->updatePassword((int) $reset['user_id'], password_hash($password, PASSWORD_DEFAULT));
        $this->users->deleteResetToken((int) $reset['id']);
        $this->activity->record((int) $reset['user_id'], 'password_reset_completed', 'Reset password completato');

        $this->redirect('/login');
    }

    public function logout(): void
    {
        $userId = Auth::user()['id'] ?? null;
        $this->activity->record($userId ? (int) $userId : null, 'logout', 'Uscita dal sistema');
        Auth::logout();
        $this->redirect('/login');
    }
}
