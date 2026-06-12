<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - LUMÉA</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .contacto-container { max-width: 1000px; margin: 0 auto; padding: 60px 20px; }
        .contacto-container h1 { text-align: center; font-family: 'Playfair Display', serif; font-size: 40px; color: #222; margin-bottom: 10px; }
        .sub { text-align: center; color: #777; margin-bottom: 40px; font-size: 15px; }
        .contacto-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; }
        .contacto-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(138, 111, 191, 0.15);
            padding: 30px 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(138, 111, 191, 0.03);
            transition: all 0.3s ease;
        }
        .contacto-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(138, 111, 191, 0.08); border-color: rgba(138, 111, 191, 0.3); }
        .contacto-card i { font-size: 28px; color: #8A6FBF; margin-bottom: 15px; }
        .contacto-card h3 { font-family: 'Playfair Display', serif; font-size: 18px; color: #222; margin-bottom: 10px; }
        .contacto-card p { font-size: 14px; color: #666; line-height: 1.5; }
        .redes { margin-top: 50px; text-align: center; }
        .redes a { display: inline-block; margin: 10px; padding: 12px 24px; border-radius: 12px; text-decoration: none; background: white; border: 1px solid rgba(138, 111, 191, 0.15); color: #444; font-size: 14px; font-weight: 500; transition: all 0.3s ease; }
        .redes a i { margin-right: 6px; color: #8A6FBF; }
        .redes a:hover { background: #fdfbff; border-color: #8A6FBF; transform: translateY(-2px); }
        .mapa { margin-top: 50px; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(138, 111, 191, 0.1); }
    </style>
</head>
<body>

<?php include("navbar.php"); ?>
<a href="carrito.php" class="carrito-float">🛒</a>

<div class="contacto-container fade-in">
    <h1>Contáctanos</h1>
    <p class="sub">Estamos aquí para acompañarte en tu experiencia Lúmea ✨</p>

    <div class="contacto-grid">
        <div class="contacto-card">
            <i class="fa-solid fa-location-dot"></i>
            <h3>Ubicación</h3>
            <p>Av. Universitaria 123<br>Los Olivos - Lima</p>
        </div>
        <div class="contacto-card">
            <i class="fa-solid fa-phone"></i>
            <h3>Teléfono</h3>
            <p>+51 987 654 321</p>
        </div>
        <div class="contacto-card">
            <i class="fa-solid fa-envelope"></i>
            <h3>Correo</h3>
            <p>contacto@lumea.com</p>
        </div>
        <div class="contacto-card">
            <i class="fa-solid fa-clock"></i>
            <h3>Horario</h3>
            <p>Lunes a Sábado<br>9:00 AM - 8:00 PM</p>
        </div>
    </div>

    <div class="redes">
        <a href="#" target="_blank"><i class="fa-brands fa-instagram"></i> Instagram</a>
        <a href="#" target="_blank"><i class="fa-brands fa-facebook"></i> Facebook</a>
        <a href="#" target="_blank"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
    </div>

    <div class="mapa">
        <iframe 
            src="https://maps.google.com/maps?q=Av.%20Universitaria%20123,%20Los%20Olivos,%20Lima&t=&z=15&ie=UTF8&iwloc=&output=embed"
            width="100%" 
            height="350" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</div>

<?php include("chat_ui.php"); ?>
</body>
</html>