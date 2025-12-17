<?php
// cron.php - Run this via cron job (e.g. 0 9 * * * php /path/to/jfinder/cron.php)

// Ensure we are in CLI
if (php_sapi_name() !== 'cli') {
    die("This script must be run from the command line.");
}

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use App\Services\AutoFinder;

echo "Starting JFinder Job Hunt...\n";

try {
    $finder = new AutoFinder();
    $count = $finder->run();
    echo "Success! Found $count new potential jobs.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "Done.\n";
