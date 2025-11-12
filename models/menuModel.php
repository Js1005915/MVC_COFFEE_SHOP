<?php 
include __DIR__ . '/db.php';

function get_Drinks(){


    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT * FROM `beverages`");
    $stmt->execute();
    return $stmt->fetchAll();


}





?>