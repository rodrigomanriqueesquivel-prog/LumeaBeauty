<?php
session_start();

// 🔒 PROTEGER ACCESO
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit();
}

// 💾 GUARDAR RESERVA
if(isset($_POST['guardar'])){

    if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])){

        $reserva = [
            "usuario" => $_SESSION['login'],
            "servicios" => $_SESSION['carrito'],
            "fecha" => $_POST['fecha'],
            "hora" => $_POST['hora'],
            "metodo_pago" => $_POST['metodo_pago']
        ];

        $_SESSION['todas_reservas'][] = $reserva;

        // limpiar carrito
        unset($_SESSION['carrito']);

        $mensaje = "✨ Tu reserva fue confirmada con éxito";
    } else {
        $error = "No tienes servicios en el carrito";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reservar Experiencia - LUMÉA</title>

<link rel="stylesheet" href="estilos.css">

<!-- 💜 FUENTES PREMIUM -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Montserrat:wght@300;400&display=swap" rel="stylesheet">

<style>

/* 💎 CONTENEDOR PRINCIPAL */
.container{
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:16px;
    max-width:420px;
    margin:auto;
    box-shadow:0 8px 30px rgba(0,0,0,0.05);
}

/* TITULOS */
h1{
    font-family:'Playfair Display', serif;
    font-weight:600;
    text-align:center;
    margin-bottom:20px;
}

/* INPUTS */
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:12px;
    border:1px solid #eee;
    font-family:'Montserrat', sans-serif;
}

/* BOTÓN */
button{
    width:100%;
    padding:14px;
    background:#D1C4E9;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-family:'Montserrat';
    transition:0.3s;
}

button:hover{
    background:#c3b4e0;
}

/* RESUMEN */
.resumen{
    background:#FCF9F9;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
    border:1px solid #eee;
}

/* MENSAJES */
.success{
    text-align:center;
    color:#6a5acd;
    margin-bottom:10px;
}

.error{
    text-align:center;
    color:#ff6b6b;
    margin-bottom:10px;
}

/* BOTÓN FLOTANTE */
.carrito-float{
    position:fixed;
    bottom:20px;
    right:20px;
    width:60px;
    height:60px;
    background:#D1C4E9;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
    font-size:22px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<?php include("navbar.php"); ?>

<!-- 🛒 BOTÓN -->
<a href="carrito.php" class="carrito-float">🛒</a>

<div class="seccion-lumea">

    <h1>Reserva tu momento ✨</h1>

    <div class="container fade-in">

        <?php
        if(isset($mensaje)){
            echo "<p class='success'>$mensaje</p>";
        }

        if(isset($error)){
            echo "<p class='error'>$error</p>";
        }
        ?>

        <!-- 💜 RESUMEN -->
        <?php

        if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])){

            $total = 0;

            echo "<div class='resumen'>";
            echo "<h3 style='font-family:Playfair Display;'>Servicios elegidos</h3>";

            foreach($_SESSION['carrito'] as $item){

                $total += $item['precio'];

                echo "<p>• {$item['nombre']} - S/ {$item['precio']}</p>";
            }

            echo "<hr>";
            echo "<p><strong>Total: S/ $total</strong></p>";
            echo "</div>";

        } else {
            echo "<p style='text-align:center;'>No tienes servicios en tu carrito 😢</p>";
        }

        ?>

        <!-- 💜 FORMULARIO -->
        <form method="POST">

            <input type="text" name="nombre" placeholder="Tu nombre" required>

            <input type="date" name="fecha" required>

            <input type="time" name="hora" required>

            <label><strong>Método de pago</strong></label>
            <select name="metodo_pago" required>
                <option value="">Seleccione una opción</option>
                <option value="Yape">Yape</option>
                <option value="Plin">Plin</option>
                <option value="Visa">Visa / Mastercard</option>
                <option value="PagoEfectivo">PagoEfectivo</option>
            </select>

        <!-- YAPE -->
        <div id="yape-box" style="display:none; text-align:center; margin-top:15px;">
            <p><strong>Escanea el QR para pagar con Yape</strong></p>
            <img src="imagenes/yape.jpeg" alt="QR Yape" style="width:220px; border-radius:10px;">
            <p>Número Yape: 994 698 765</p>
        </div>

        <!-- PLIN -->
        <div id="plin-box" style="display:none; text-align:center; margin-top:15px;">
            <p><strong>Escanea el QR para pagar con Plin</strong></p>
            <img src="imagenes/plin.jpeg" width="220">
            <p>994 698 765</p>
        </div>

        <!-- VISA -->
        <div id="visa-box" style="display:none; margin-top:15px;">
            <div style="text-align:center;">
                <img src="imagenes/visa.jpeg"
                alt="Visa"
                style="width:220px; border-radius:10px;">
            </div>
            <input type="text"
                    name="numero_tarjeta"
                    placeholder="Número de tarjeta">
            <input type="text"
                    name="caducidad"
                    placeholder="MM/AA">
            <input type="text"
                    name="cvv"
                    placeholder="CVV">
        </div>

         <!-- PagoEfectivo -->
        <div id="pagoefectivo-box" style="display:none; text-align:center; margin-top:15px;">
            <img src="imagenes/pago.jpeg"
                 alt="PagoEfectivo"
                style="width:220px; border-radius:10px;">

            <p><strong>Código de Pago:</strong></p>
            <h2 id="codigoPago" style="color:#8A6FBF;">
                ------
             </h2>
            <p><strong>Tiempo restante:</strong></p>
            <h3 id="contadorPago" style="color:#ff6b6b;">
                05:00:00
            </h3>
             <p style="color:#666;">
                 Este código tiene una duración máxima de 5 horas.
            </p>
        </div>

            <button name="guardar">Confirmar reserva</button>

        </form>

    </div>

</div>

<!-- 💬 CHATBOT -->
<button onclick="toggleChat()" class="carrito-float" style="bottom:90px;">💬</button>

<div id="chat" style="display:none; position:fixed; bottom:160px; right:20px; width:300px; height:380px; background:white; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,0.1); overflow:hidden;">

    <div style="background:#D1C4E9; color:white; padding:12px; font-weight:bold;">
        Lúmea Asistente
        <span onclick="toggleChat()" style="float:right; cursor:pointer;">×</span>
    </div>

    <div id="chat-content" style="padding:10px; height:250px; overflow-y:auto; font-size:14px;">
        <p>✨ Hola, ¿en qué puedo ayudarte?</p>

        <button onclick="enviar('reserva')">📅 Reservar</button>
        <button onclick="enviar('ubicacion')">📍 Ubicación</button>
        <button onclick="enviar('pago')">💳 Pagos</button>
    </div>

</div>

<script>

function toggleChat(){
    let chat = document.getElementById("chat");
    chat.style.display = (chat.style.display === "none") ? "block" : "none";
}

function enviar(tipo){

    let respuesta = "";

    if(tipo === "reserva"){
        respuesta = "Puedes reservar directamente aquí 💜";
    }
    else if(tipo === "ubicacion"){
        respuesta = "📍 Av. Universitaria 123 - Los Olivos";
    }
    else if(tipo === "pago"){
        respuesta = "Aceptamos Yape, Plin y tarjetas 💳";
    }

    document.getElementById("chat-content").innerHTML += "<p>"+respuesta+"</p>";
}

</script>
<script>

const metodoPago = document.querySelector('select[name="metodo_pago"]');

metodoPago.addEventListener('change', function(){

    // Ocultar todos
    document.getElementById('yape-box').style.display = 'none';
    document.getElementById('plin-box').style.display = 'none';
    document.getElementById('visa-box').style.display = 'none';
    document.getElementById('pagoefectivo-box').style.display = 'none';

    // Mostrar el seleccionado
    if(this.value === 'Yape'){
        document.getElementById('yape-box').style.display = 'block';
    }

    if(this.value === 'Plin'){
        document.getElementById('plin-box').style.display = 'block';
    }

    if(this.value === 'Visa'){
        document.getElementById('visa-box').style.display = 'block';
    }

    if(this.value === 'PagoEfectivo'){

        document.getElementById('pagoefectivo-box').style.display = 'block';

        let codigo = Math.floor(100000 + Math.random() * 900000);

        document.getElementById('codigoPago').innerHTML = codigo;

        let tiempo = 5 * 60 * 60;

        clearInterval(window.temporizadorPago);

        window.temporizadorPago = setInterval(function(){

            let horas = Math.floor(tiempo / 3600);
            let minutos = Math.floor((tiempo % 3600) / 60);
            let segundos = tiempo % 60;

            document.getElementById("contadorPago").innerHTML =
                String(horas).padStart(2,'0') + ":" +
                String(minutos).padStart(2,'0') + ":" +
                String(segundos).padStart(2,'0');

            tiempo--;

            if(tiempo < 0){

                clearInterval(window.temporizadorPago);

                document.getElementById("contadorPago").innerHTML =
                    "Código vencido";

                document.getElementById("codigoPago").innerHTML =
                    "EXPIRADO";
            }

        }, 1000);
    }

});
</script>
<?php include("chat_ui.php"); ?>
</body>
</html>