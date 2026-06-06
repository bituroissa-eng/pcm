<?php
header('Content-Type: application/json');

try {
    $projectRoot = dirname(__DIR__);
    chdir($projectRoot);
    
    // Test 1: Check if autoloader exists
    $autoload = $projectRoot . '/vendor/autoload.php';
    if (!file_exists($autoload)) {
        throw new Exception("Autoloader not found at: $autoload");
    }
    
    // Test 2: Load autoloader
    require $autoload;
    echo json_encode(['status' => 'ok', 'message' => 'Autoloader loaded']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

