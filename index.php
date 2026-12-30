
<?php
session_start();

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

// Public routes that do not require login
$publicRoutes = [
    'logincontroller'
];

// Check authentication
if (!in_array($controllerName, $publicRoutes) &&
    !isset($_SESSION['staff_num'])) {

    header("Location: " . BASE_URL . "logincontroller");
    exit;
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
