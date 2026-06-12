<?php
session_start();

// 🔐 Inicializar carrito si no existe
if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}

// ➕ AGREGAR PRODUCTO
if(isset($_GET['add']) && isset($_GET['precio'])){
    $item = [
        "nombre" => $_GET['add'],
        "precio" => floatval($_GET['precio'])
    ];

    $_SESSION['carrito'][] = $item;
}

// ❌ ELIMINAR PRODUCTO
if(isset($_GET['remove'])){
    if(isset($_SESSION['carrito'][$_GET['remove']])){
        unset($_SESSION['carrito'][$_GET['remove']]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Carrito - LUMÉA</title>

<link rel="stylesheet" href="estilos.css">

<style>

/* 💎 CONTENEDOR PREMIUM */
.carrito-container{
    max-width:900px;
    margin:60px auto;
    padding:20px;
}

/* 💎 TÍTULO */
.carrito-container h1{
    font-family:'Playfair Display', serif;
    font-size:32px;
    text-align:center;
    margin-bottom:30px;
}

/* 💎 ITEM */
.item-carrito{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px;
    margin-bottom:15px;
    border-radius:16px;
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(10px);
    border:1px solid #eee;
    transition:0.3s;
}

.item-carrito:hover{
    transform:translateY(-3px);
}

/* 💎 INFO */
.item-info p{
    margin:3px 0;
}

/* 💎 BOTÓN ELIMINAR */
.btn-eliminar{
    background:#ff6b6b;
    color:white;
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.btn-eliminar:hover{
    opacity:0.8;
}

/* 💎 TOTAL */
.total{
    text-align:center;
    font-size:22px;
    margin-top:25px;
    font-weight:500;
}

/* 💎 BOTÓN RESERVAR */
.btn-reservar{
    display:block;
    width:fit-content;
    margin:25px auto;
    padding:12px 30px;
    border-radius:30px;
    text-decoration:none;
    background:#8A6FBF;
    color:white;
    transition:0.3s;
}

.btn-reservar:hover{
    transform:scale(1.05);
}

/* 💬 CHATBOT BOTÓN */
.chat-btn{
    bottom:90px !important;
}

</style>

</head>

<body>

<?php include("navbar.php"); ?>

<!-- 🛒 BOTÓN FLOTANTE -->
<a href="carrito.php" class="carrito-float">🛒</a>

<!-- 💬 CHATBOT -->
<button onclick="toggleChat()" class="carrito-float chat-btn">💬</button>

<div id="chat" class="chat-widget">
    <div class="chat-header">
        Lúmea ✨
        <span onclick="toggleChat()" style="float:right; cursor:pointer;">×</span>
    </div>
    <div class="chat-body" id="chat-body">
        <p>Hola 💜 ¿Cómo puedo ayudarte?</p>

        <button onclick="enviar('reservar')">📅 Reservar</button>
        <button onclick="enviar('ubicacion')">📍 Ubicación</button>
        <button onclick="enviar('promos')">🎁 Promos</button>
    </div>
</div>

<div class="carrito-container">

    <h1>Tu selección ✨</h1>

    <?php

    if(!empty($_SESSION['carrito'])){

        $total = 0;

        foreach($_SESSION['carrito'] as $index => $item){

            $total += $item['precio'];

            echo "
            <div class='item-carrito'>
                <div class='item-info'>
                    <p><strong>{$item['nombre']}</strong></p>
                    <p>S/ {$item['precio']}</p>
                </div>

                <a href='carrito.php?remove=$index' class='btn-eliminar'>
                    Eliminar
                </a>
            </div>";
        }

        echo "<div class='total'>Total: S/ $total</div>";

        if(isset($_SESSION['login'])){
            echo "<a href='citas.php' class='btn-reservar'>Continuar reserva</a>";
        } else {
            echo "<a href='login.php' class='btn-reservar'>Inicia sesión</a>";
        }

    } else {
        echo "<p style='text-align:center;'>Tu carrito está vacío 🥺</p>";
    }

    ?>

</div>

<!-- 💬 SCRIPT CHAT -->
<script>

function toggleChat(){
    let chat = document.getElementById("chat");
    chat.style.display = (chat.style.display === "block") ? "none" : "block";
}

function enviar(tipo){

    let respuesta = "";

    switch(tipo){
        case "reservar":
            respuesta = "✨ Puedes reservar desde el carrito o en la sección de citas.";
        break;

        case "ubicacion":
            respuesta = "📍 Av. Universitaria 123, Los Olivos";
        break;

        case "promos":
            respuesta = "🎁 20% OFF en faciales esta semana";
        break;
    }

    let chat = document.getElementById("chat-body");
    chat.innerHTML += "<p style='margin-top:10px;'>"+respuesta+"</p>";
}

</script>
<?php include("chat_ui.php"); ?>
</body>
</html>