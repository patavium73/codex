<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Gestione autenticazione e autorizzazione basata su sessione.
 */
final class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function login(array $user, array $permissions = []): void
    {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'permissions' => $permissions,
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
    }

    public static function hasRole(string $role): bool
    {
        return (self::user()['role'] ?? '') === $role;
    }

    public static function can(string $permission): bool
    {
        $permissions = self::user()['permissions'] ?? [];
        return in_array($permission, $permissions, true);
    }
}
