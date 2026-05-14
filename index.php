<?php
// Main entry point

require_once 'config/database.php';
require_once 'app/Controller.php';
require_once 'app/Model.php';
require_once 'app/Models.php';
require_once 'app/controllers/Auth.php';
require_once 'app/controllers/Dashboard.php';
require_once 'app/controllers/Product.php';
require_once 'app/controllers/Ingredient.php';
require_once 'app/controllers/Customer.php';
require_once 'app/controllers/Supplier.php';
require_once 'app/controllers/Purchase.php';
require_once 'app/controllers/Sale.php';
require_once 'app/controllers/Invoice.php';
require_once 'app/controllers/Production.php';
require_once 'app/controllers/Report.php';
require_once 'app/controllers/Category.php';
require_once 'app/controllers/User.php';

// Base URL
define('BASE_URL', 'http://localhost:8000/');

// Router
$uri = $_SERVER['REQUEST_URI'];
$uri = str_replace(BASE_URL, '', $uri);
$uri = parse_url($uri, PHP_URL_PATH);
$uri = trim($uri, '/');

// Default route: redirect to dashboard if logged in, else login
if (empty($uri)) {
    if (isset($_SESSION['user_id'])) {
        redirect(BASE_URL . 'dashboard');
    } else {
        redirect(BASE_URL . 'login');
    }
}

// Load routes
$routes = require 'config/routes.php';

// Find matching route
$matchedRoute = null;
$params = [];

foreach ($routes as $pattern => $route) {
    $regex = preg_replace('/\(\d+\)/', '(\d+)', $pattern);
    $regex = '#^' . $regex . '$#';

    if (preg_match($regex, $uri, $matches)) {
        $matchedRoute = $route;
        array_shift($matches); // Remove full match
        $params = $matches;
        break;
    }
}

// If no route matched, try direct file
if (!$matchedRoute) {
    $filePath = 'views/' . $uri . '.php';
    if (file_exists($filePath)) {
        ob_start();
        include $filePath;
        $content = ob_get_clean();
        echo $content;
        exit();
    } else {
        http_response_code(404);
        echo "404 - Page not found";
        exit();
    }
}

// Check authentication
if ($matchedRoute['auth'] && !isset($_SESSION['user_id'])) {
    redirect(BASE_URL . 'login');
}

// Instantiate controller
$controllerName = $matchedRoute['controller'];
$actionName = $matchedRoute['action'];

$controller = new $controllerName();

if (method_exists($controller, $actionName)) {
    call_user_func_array([$controller, $actionName], $params);
} else {
    http_response_code(404);
    echo "Action not found";
}
