<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$projectRoot = dirname(__DIR__);
chdir($projectRoot);

// Register the Composer autoloader...
require $projectRoot . '/vendor/autoload.php';

try {
    // Bootstrap Laravel and handle the request...
    /** @var Application $app */
    $app = require_once $projectRoot . '/bootstrap/app.php';
    
    // Health check endpoint
    if ($_SERVER['REQUEST_URI'] === '/api/health' || $_SERVER['REQUEST_URI'] === '/health') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ok', 'timestamp' => date('c')]);
        exit(0);
    }
    
    // Handle normal requests
    $app->handleRequest(Request::capture());
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => basename($e->getFile()),
        'line' => $e->getLine(),
        'trace' => explode("\n", $e->getTraceAsString())
    ]);
}

