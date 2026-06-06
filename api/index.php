<?php

/**
 * Vercel Serverless PHP Entry Point for Laravel
 * 
 * This file acts as the bridge between Vercel's serverless functions
 * and Laravel's HTTP kernel.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Test if PHP is working
error_reporting(E_ALL);
ini_set('display_errors', '1');

try {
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
    
    // Output response
    http_response_code($response->getStatusCode());
    foreach ($response->headers->all() as $name => $values) {
        foreach ((array) $values as $value) {
            header($name . ': ' . $value, false);
        }
    }
    
    echo $response->getContent();
    $kernel->terminate($request, $response);
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "=== Laravel Bootstrap Error ===\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n\n";
    echo "Stack Trace:\n";
    echo $e->getTraceAsString();
}
