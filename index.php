
<?php
session_start();

// Prevent browser cache from showing authenticated pages after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';

// Get URL
if (isset($_GET['url'])) {
    $url = explode('/', rtrim($_GET['url'], '/'));
} else {
    $url = array();
}

// Default controller
$controllerName = !empty($url[0]) ? $url[0] : 'homecontroller';
$method = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

// Public routes
$publicRoutes = [
    'logincontroller'
];

// Check authentication
if (!in_array($controllerName, $publicRoutes, true) &&
    !isset($_SESSION['staff_num'])) {

    header("Location: " . BASE_URL . "logincontroller");
    exit;
}

// Dashboard access: Admin only
// The homepage (views/home.php) is treated as the Dashboard.
if (empty($url[0]) &&
    ($_SESSION['staff_role'] ?? '') !== 'Admin') {

    http_response_code(403);
    exit('Access denied. Only Admin can access the Dashboard.');
}

// Load controller
if (!empty($url[0])) {

    $controllerFile = "controllers/$controllerName.php";

    if (file_exists($controllerFile)) {

        require_once $controllerFile;

        $controller = new $controllerName();

        if (method_exists($controller, $method)) {
            call_user_func_array([$controller, $method], $params);
        } else {
            http_response_code(404);
            echo "Method not found!";
        }

    } else {
        http_response_code(404);
        echo "Controller not found!";
    }

} else {

    require_once 'views/home.php';
    exit;
}
?>
