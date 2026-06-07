#!/usr/bin/env php
<?php
/**
 * Vercel Deployment Diagnostic Script
 * Usage: php diagnose.php
 */

echo "\n=== PCM App - Vercel Deployment Diagnostics ===\n\n";

$projectRoot = __DIR__;
chdir($projectRoot);

// Check 1: Composer dependencies
echo "[1] Checking Composer dependencies...\n";
if (file_exists($projectRoot . '/vendor/autoload.php')) {
    echo "    ✓ Composer installed\n";
} else {
    echo "    ✗ Composer NOT installed - Run: composer install\n";
    exit(1);
}

// Check 2: .env file
echo "[2] Checking .env file...\n";
if (file_exists($projectRoot . '/.env')) {
    echo "    ✓ .env file exists\n";
} else {
    echo "    ✗ .env file missing - Copy from .env.example: cp .env.example .env\n";
}

// Check 3: APP_KEY
echo "[3] Checking APP_KEY...\n";
$env = file_get_contents($projectRoot . '/.env');
if (strpos($env, 'APP_KEY=base64:') !== false) {
    echo "    ✓ APP_KEY is set\n";
} else {
    echo "    ⚠ APP_KEY not set - Will auto-generate on Vercel deploy\n";
}

// Check 4: Laravel Bootstrap
echo "[4] Testing Laravel Bootstrap...\n";
try {
    require $projectRoot . '/vendor/autoload.php';
    $app = require_once $projectRoot . '/bootstrap/app.php';
    echo "    ✓ Laravel bootstrapped successfully\n";
} catch (Throwable $e) {
    echo "    ✗ Laravel bootstrap failed:\n";
    echo "      Error: " . $e->getMessage() . "\n";
    echo "      File: " . $e->getFile() . "\n";
    echo "      Line: " . $e->getLine() . "\n";
    exit(1);
}

// Check 5: Database connection
echo "[5] Testing Database Connection...\n";
try {
    $pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();
    if ($pdo) {
        echo "    ✓ Database connection successful\n";
    }
} catch (Throwable $e) {
    echo "    ✗ Database connection failed:\n";
    echo "      Error: " . $e->getMessage() . "\n";
    if (env('DB_CONNECTION') === 'sqlite') {
        $dbPath = env('DB_DATABASE', database_path('database.sqlite'));
        echo "      SQLite path: " . $dbPath . "\n";
        if (!file_exists($dbPath)) {
            echo "      ✓ File will be created on migration\n";
        }
    }
}

// Check 6: Required migrations
echo "[6] Checking Migration Status...\n";
try {
    $migrations = DB::table('migrations')->get();
    if ($migrations->count() > 0) {
        echo "    ✓ Migrations have run: " . $migrations->count() . " migrations applied\n";
    } else {
        echo "    ⚠ No migrations found - Will run on Vercel deploy\n";
    }
} catch (Throwable $e) {
    echo "    ⚠ Cannot check migrations: " . $e->getMessage() . "\n";
    echo "      Migrations table may not exist yet\n";
}

// Check 7: Storage & Cache directories
echo "[7] Checking Required Directories...\n";
$dirs = [
    'storage/logs',
    'storage/framework',
    'storage/app',
    'bootstrap/cache',
];
foreach ($dirs as $dir) {
    $path = $projectRoot . '/' . $dir;
    if (is_dir($path) && is_writable($path)) {
        echo "    ✓ " . $dir . "\n";
    } else {
        echo "    ✗ " . $dir . " - Not writable (will fail on Vercel)\n";
    }
}

// Check 8: Asset build
echo "[8] Checking Asset Build...\n";
if (file_exists($projectRoot . '/public/build/manifest.json')) {
    $manifest = json_decode(file_get_contents($projectRoot . '/public/build/manifest.json'), true);
    echo "    ✓ Vite assets built: " . count($manifest) . " files\n";
} else {
    echo "    ⚠ No Vite build found - Run: npm run build\n";
}

// Check 9: Config cache
echo "[9] Testing Config Cache...\n";
try {
    Artisan::call('config:cache', ['--quiet' => true]);
    echo "    ✓ Config cache generated\n";
} catch (Throwable $e) {
    echo "    ⚠ Config cache failed: " . $e->getMessage() . "\n";
}

// Check 10: vercel.json
echo "[10] Checking vercel.json Configuration...\n";
if (file_exists($projectRoot . '/vercel.json')) {
    $config = json_decode(file_get_contents($projectRoot . '/vercel.json'), true);
    if (isset($config['buildCommand']) && strpos($config['buildCommand'], 'php artisan key:generate') !== false) {
        echo "    ✓ vercel.json configured with key generation\n";
    }
    if (isset($config['env']['DB_CONNECTION'])) {
        echo "    ✓ Database connection set: " . $config['env']['DB_CONNECTION'] . "\n";
    }
} else {
    echo "    ✗ vercel.json not found\n";
}

echo "\n=== Summary ===\n";
echo "If all checks pass, your app is ready for Vercel deployment.\n";
echo "If any checks failed, fix the issues before deploying.\n\n";
echo "Next Steps:\n";
echo "1. Run: php artisan migrate\n";
echo "2. Run: npm run build\n";
echo "3. Commit changes: git add . && git commit -m 'fix: vercel deployment'\n";
echo "4. Push to Vercel: git push\n";
echo "5. Monitor deployment: Check Vercel dashboard or 'vercel logs <url>'\n\n";
