<?php
session_start();

if(isset($_GET['id'])){

    $id = $_GET['id'];

    if(isset($_SESSION['promos'][$id])){

        $promo = $_SESSION['promos'][$id];

        $_SESSION['carrito'][] = [
            "nombre" => $promo['texto'],
            "precio" => $promo['precio']
        ];
    }
}

header("Location: carrito.php");
exit();
?>