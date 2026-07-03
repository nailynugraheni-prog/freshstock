<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;

final class AuthController
{
    public function showLogin(?string $error = null): void
    {
        View::render('auth/login', [
            'error' => $error,
        ]);
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->showLogin('Email dan password wajib diisi.');
            return;
        }

        if (!Auth::attempt($email, $password)) {
            $this->showLogin('Email atau password salah.');
            return;
        }

        redirect('index.php?page=dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('index.php?page=login');
    }
}
