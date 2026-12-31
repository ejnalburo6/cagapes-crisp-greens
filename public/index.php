<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/Helpers/bootstrap.php';

$routes = require BASE_PATH . '/routes/web.php';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rtrim($path, '/') ?: '/';

foreach ($routes as [$routeMethod, $routePath, $handler]) {
    if ($method === $routeMethod && $path === $routePath) {
        [$controllerName, $action] = explode('@', $handler, 2);
        $class = 'App\\Controllers\\' . $controllerName;
        if (class_exists($class) && method_exists($class, $action)) {
            (new $class())->$action();
            exit;
        }
        http_response_code(501);
        echo 'Route registered; controller implementation is pending.';
        exit;
    }
}
http_response_code(404);
echo 'Page not found.';
