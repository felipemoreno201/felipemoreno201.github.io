<?php
session_start();
require_once 'config/database.php';
require_once 'controller/RestauranteController.php';

$controller = new RestauranteController();
$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'menu':
        $controller->menu();
        break;
   case 'banners':
        include 'views/banners.php';

        break;
    default:
    
        $controller->home();
         
}
