<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

/**
 * CCSI - Crystal Care Support Initiative
 * Entry Point / Front Controller
 * 
 * All requests are routed through this single entry point
 * using URL rewriting (.htaccess)
 */

define('BASE_PATH', dirname(dirname(__FILE__)));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('VIEWS_PATH', APP_PATH . '/Views');

// Load environment variables
if (file_exists(BASE_PATH . '/.env')) {
    $dotenv = parse_ini_file(BASE_PATH . '/.env');
    if ($dotenv !== false) {
        foreach ($dotenv as $key => $value) {
            $_ENV[$key] = $value;
        }
    }
}

// PSR-4 Autoloading
require_once BASE_PATH . '/vendor/autoload.php';

use App\Core\Application;

// Initialize Application
$app = new Application();

// Run application
$app->run();
