<?php
require_once "controller/StudentController.php";

$controller = new StudentController();

$ac = $_GET['action']??'home';

switch($ac){
    case 'create':
        $controller->create();
        break;
    default:
        include "view/create.php";
}

?>