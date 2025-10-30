<?php
session_start();
require_once '../config/db.php';

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'employee';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$controllerFile = "../controllers/" . ucfirst($controller) . "Controller.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = ucfirst($controller) . "Controller";
    $obj = new $controllerClass();
    if (method_exists($obj, $action)) {
        $obj->$action();
    } else {
        echo "Action không tồn tại!";
    }
} else {
    echo "Controller không tồn tại!";
}
?>
