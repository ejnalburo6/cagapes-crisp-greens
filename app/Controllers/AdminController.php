<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Response;
use App\Middleware\AuthMiddleware;
use App\Services\AuthService;

final class AdminController
{
    public function index(): void
    {
        AuthMiddleware::requirePermission('dashboard.view');
        $user = AuthService::user();
        $name = Response::escape($user['full_name'] ?? 'Staff');
        $roles = Response::escape(implode(', ', $user['roles'] ?? []));
        $token = Response::escape(Csrf::token());
        Response::html('<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administration | CAGAPE\'S CRISP Greens</title><link rel="stylesheet" href="/assets/css/app.css"><style>.admin{max-width:1000px;margin:4rem auto;padding:2rem}.panel{background:white;border-radius:16px;padding:1.5rem;margin-top:1.5rem}button{background:#183d2b;color:white;border:0;padding:.7rem 1rem;border-radius:8px;cursor:pointer}</style></head><body><main class="admin"><p class="eyebrow">CAGAPE\'S CRISP GREENS / ADMINISTRATION</p><h1>Welcome, ' . $name . '.</h1><p>Roles: ' . $roles . '</p><section class="panel"><h2>Phase 2 foundation</h2><p>Authentication and role-based access are active. Dashboard metrics and management modules will be connected in subsequent phases.</p></section><form method="post" action="/admin/logout"><input type="hidden" name="_csrf" value="' . $token . '"><button type="submit">Sign out</button></form></main></body></html>');
    }
}
