<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = User::findByEmailWithRole($email);

        if (!$user) {
            return false;
        }

        if ($password !== $user['password']) {
            return false;
        }

        unset($user['password']);
        $_SESSION['user'] = $user;

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('index.php?page=login');
        }
    }

    public static function hasRole(string|array $roles): bool
    {
        if (!self::check()) {
            return false;
        }

        $current = strtolower((string) ($_SESSION['user']['role_name'] ?? ''));

        foreach ((array) $roles as $role) {
            if ($current === strtolower($role)) {
                return true;
            }
        }

        return false;
    }
}
