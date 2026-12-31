<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Response;
use App\Services\AuthService;
use App\Services\Database;
use Throwable;

final class AuthController
{
    public function showLogin(): void
    {
        if (AuthService::user() !== null) { header('Location: /admin'); exit; }
        $token = Response::escape(Csrf::token());
        $message = isset($_SESSION['flash_error']) ? '<p class="error">' . Response::escape((string)$_SESSION['flash_error']) . '</p>' : '';
        unset($_SESSION['flash_error']);
        Response::html('<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Staff login | CAGAPE\'S CRISP Greens</title><link rel="stylesheet" href="/assets/css/app.css"><style>.login{max-width:430px;margin:8vh auto;padding:2rem;background:white;border-radius:18px;box-shadow:0 16px 60px #183d2b12}.login label{display:block;margin:1rem 0 .35rem}.login input{width:100%;padding:.8rem;border:1px solid #ccd5c9;border-radius:8px}.login button{margin-top:1.3rem;background:#183d2b;color:white;padding:.85rem 1.2rem;border:0;border-radius:8px;width:100%;font-weight:700}.error{color:#a12b22}</style></head><body><main class="login"><p class="eyebrow">THE LITTLE BACKYARD FARM</p><h1>Staff sign in</h1>' . $message . '<form method="post" action="/admin/login"><input type="hidden" name="_csrf" value="' . $token . '"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" required maxlength="190"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required><button type="submit">Sign in</button></form></main></body></html>');
    }

    public function login(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(419); echo 'Invalid or expired form token.'; return;
        }
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || strlen($password) > 4096) {
            $_SESSION['flash_error'] = 'Unable to sign in with those credentials.';
            header('Location: /admin/login'); return;
        }
        try {
            $auth = new AuthService(Database::connection());
            if (!$auth->login($email, $password)) {
                $_SESSION['flash_error'] = 'Unable to sign in with those credentials. Try again later or contact an administrator.';
                header('Location: /admin/login'); return;
            }
            header('Location: /admin');
        } catch (Throwable $e) {
            error_log('Authentication error: ' . $e->getMessage());
            http_response_code(503);
            echo 'Sign-in is temporarily unavailable. Please try again later.';
        }
    }

    public function logout(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(419); echo 'Invalid or expired form token.'; return;
        }
        (new AuthService(Database::connection()))->logout();
        header('Location: /admin/login');
    }
}
