<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Response;

final class HomeController
{
    public function index(): void
    {
        $pageTitle = "CAGAPE'S CRISP Greens | The Little Backyard Farm";
        ob_start();
        require BASE_PATH . '/resources/views/pages/home.php';
        $content = (string) ob_get_clean();
        ob_start();
        require BASE_PATH . '/resources/views/layouts/public.php';
        Response::html((string) ob_get_clean());
    }
}
