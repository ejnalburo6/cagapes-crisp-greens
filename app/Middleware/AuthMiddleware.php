<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Services\AuthService;

final class AuthMiddleware
{
    public static function requireLogin(): void
    {
        if (AuthService::user() === null) {
            header('Location: /admin/login');
            exit;
        }
    }

    public static function requirePermission(string $permission): void
    {
        self::requireLogin();
        if (!AuthService::can($permission)) {
            http_response_code(403);
            echo 'You do not have permission to access this resource.';
            exit;
        }
    }
}
