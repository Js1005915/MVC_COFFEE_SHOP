<?php 

$header = __DIR__ . '/../partials/header.php';
$footer = __DIR__ . '/../partials/footer.php';

include __DIR__ . '/../models/menuModel.php';

function showPage($view) {
    global $header;
    global $footer;

    $view = __DIR__ . "/../views/$view.php";
    include $header;
    include $view;
    include $footer;
}

function show_Menu() {
    global $header;
    global $footer;
    $beverages = get_Drinks();
    include $header;
    include __DIR__ . '/../views/menu.php';
    include $footer;
}




?>