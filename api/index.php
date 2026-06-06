<?php
header('Content-Type: application/json');

try {
    $projectRoot = dirname(__DIR__);
    chdir($projectRoot);
    
    // Load autoloader
    require $projectRoot . '/vendor/autoload.php';
    
    // Test Laravel bootstrap
    $app = require_once $projectRoot . '/bootstrap/app.php';
    
    echo json_encode(['status' => 'ok', 'message' => 'Laravel bootstrapped successfully']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

