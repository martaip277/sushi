<?php
session_start();
date_default_timezone_set('Europe/Madrid');

include "controllers/Controller.php";
include "middleware/Auth.php";

//$action = $_GET['action'] ?? 'main';
if (!isset($_GET['action'])) {
	$action = "main";
} else if (empty($_GET['action'])) {
	$action = "showActionNotDefinedError";
} else {
	$action = $_GET['action'];
}
//get/post data
$params = $_GET;
unset($params['action']);

//middleware
$mdl = new Auth();
$currentUserName = $mdl->getCurrentUserName();
$userAllowed = $mdl->validateUserAllowed($currentUserName, $action);

$controller = new Controller($currentUserName, $params);
if(method_exists($controller, $action)) {

    $reflection = new ReflectionMethod($controller, $action);
    if (!$reflection->isPublic()) {
	    $controller->showMethodError($action);
    } else {
		if($action == 'login') {
	    	$controller->login();
		} else if($userAllowed) {
	    	$controller->$action();
		} else {
			$controller->userNotAllowed();
		}
    }
} else {
	$controller->showMethodError($action);
}
?>