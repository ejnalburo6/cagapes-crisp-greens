<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Response;

final class HomeController
{
    public function index(): void
    {
        $name = Response::escape($_ENV['APP_NAME'] ?? "CAGAPE'S CRISP Greens");
        Response::html('<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . $name . '</title><link rel="stylesheet" href="/assets/css/app.css"></head><body><main class="shell"><p class="eyebrow">THE LITTLE BACKYARD FARM</p><h1>Small Beginnings.<br><em>Growing Dreams.</em></h1><p class="lead">A little backyard, a big dream, and a passion for growing something meaningful.</p><p class="status">Project foundation is running. The public experience will be developed phase by phase.</p></main></body></html>');
    }
}
