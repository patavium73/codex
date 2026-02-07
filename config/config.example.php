<?php

declare(strict_types=1);

// Configurazione di esempio: copiare in config.php o usare il wizard di installazione.
return [
    'app' => [
        'name' => 'OpenCMMS',
        'base_url' => 'http://localhost',
        'timezone' => 'Europe/Rome',
        'dark_mode_default' => false,
    ],
    'db' => [
        'host' => '127.0.0.1',
        'database' => 'opencmms',
        'username' => 'opencmms',
        'password' => 'secret',
        'charset' => 'utf8mb4',
    ],
    'security' => [
        'csrf_token_name' => '_token',
        'session_name' => 'opencmms_session',
        'password_reset_ttl_minutes' => 60,
    ],
];
