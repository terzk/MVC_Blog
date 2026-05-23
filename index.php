<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$routes = include 'routes.php';
$action = $_GET['action'] ?? 'home';

if (array_key_exists($action, $routes)) {
    $controllerName = $routes[$action]['controller'];
    $methodName = $routes[$action]['action'];
    
    require_once "controllers/$controllerName.php";
    $controller = new $controllerName();
    $controller->$methodName();
} else {
    http_response_code(404);
    echo "Page not found";
}