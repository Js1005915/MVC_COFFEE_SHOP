<?php 

require_once __DIR__ . '/controllers/mainController.php';

$route = $_GET['route'] ?? 'main';


switch($route) {
    case 'main':
    case 'hours':
    case 'specials':
        showPage($route);
        break;

    case 'menu':
        show_Menu();
        break;

    default:
        showPage('none');
}



?>