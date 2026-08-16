<?php
// 1. Session and Error Reporting
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Constants
define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', ROOT_PATH . '/views');

// 3. Security: Check for installation
if (!file_exists(ROOT_PATH . '/config/config.php') && !str_contains($_SERVER['PHP_SELF'], 'install.php')) {
    header("Location: install.php");
    exit;
}

// 3. Autoloader
require_once APP_PATH . '/Core/Autoloader.php';
\App\Core\Autoloader::register();

// 4. Routing Logic
$route = isset($_GET['route']) ? $_GET['route'] : '';

if (empty($route) && isset($_SERVER['REQUEST_URI'])) {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $script_name = dirname($_SERVER['SCRIPT_NAME']);
    if ($script_name != '/' && strpos($uri, $script_name) === 0) {
        $uri = substr($uri, strlen($script_name));
    }
    $route = trim($uri, '/');
}

if (empty($route)) {
    $route = 'dashboard';
}

// 5. Simple Dispatcher
$parts = explode('/', trim($route, '/'));
$controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'DashboardController';
$methodName = !empty($parts[1]) ? $parts[1] : 'index';

// 6. Access Control
$publicRoutes = ['auth/login', 'subscribe', 'subscribe/submit', 'subscribe/verify', 'unsubscribe', 'unsubscribe/process', 'tracking/open', 'tracking/click', 'forms/capture', 'forms/serveScript', 'forms/success'];
if (!isset($_SESSION['admin_id']) && !in_array($route, $publicRoutes)) {
    header("Location: index.php?route=auth/login");
    exit;
}

$controllerClass = "\\App\\Controllers\\" . $controllerName;

if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    if (method_exists($controller, $methodName)) {
        $controller->$methodName();
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "Method $methodName not found in $controllerName.";
    }
} else {
    // Fallback for sub-routes or missing controllers
    header("HTTP/1.0 404 Not Found");
    echo "Controller $controllerName not found.";
    echo "<br>Route requested: " . htmlspecialchars($route);
}
