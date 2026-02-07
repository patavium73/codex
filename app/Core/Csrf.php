<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(string $name): string
    {
        if (empty($_SESSION[$name])) {
            $_SESSION[$name] = bin2hex(random_bytes(32));
        }

        return $_SESSION[$name];
    }

    public static function validate(string $name, ?string $token): bool
    {
        if (!$token || empty($_SESSION[$name])) {
            return false;
        }

        return hash_equals($_SESSION[$name], $token);
    }

    public static function regenerate(string $name): void
    {
        $_SESSION[$name] = bin2hex(random_bytes(32));
    }
}
