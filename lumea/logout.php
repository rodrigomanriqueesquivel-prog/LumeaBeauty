<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Remover solo el token activo
if (isset($_SESSION['login'])) {
    unset($_SESSION['login']);
}

// 2. Limpiar el carrito de compras del cliente saliente
if (isset($_SESSION['carrito'])) {
    unset($_SESSION['carrito']);
}

// 🔄 REDIRIGIR AL HOME DE FORMA LIMPIA
header("Location: index.php");
exit();
?>