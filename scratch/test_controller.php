<?php
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
require_once BASE_PATH . '/vendor/autoload.php';
if (file_exists(BASE_PATH . '/.env')) {
    $dotenv = parse_ini_file(BASE_PATH . '/.env');
    foreach ($dotenv as $k => $v) $_ENV[$k] = $v;
}
$app = new \App\Core\Application();
$controller = new \App\Controllers\DashboardControllers\AdminDashboardController();
try {
    $_SESSION['user_id'] = 1;
    // mock auth
    $controller->index(null, null);
    echo "SUCCESS";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
