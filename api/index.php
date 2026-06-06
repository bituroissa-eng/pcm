<?php

/**
 * Vercel Serverless PHP Entry Point for Laravel
 * 
 * This file acts as the bridge between Vercel's serverless functions
 * and Laravel's HTTP kernel.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Fix the working directory — Vercel runs from /var/task (project root)
$projectRoot = dirname(__DIR__);

// Set the working directory
chdir($projectRoot);

// Check maintenance mode
if (file_exists($maintenance = $projectRoot . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register Composer autoloader
require $projectRoot . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once $projectRoot . '/bootstrap/app.php';

// Handle the incoming request
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle(
    $request = Request::capture()
);
$response->send();
$kernel->terminate($request, $response);
