<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function urlCarrito($nombre, $precio) {
    return "carrito.php?add=" . urlencode($nombre) . "&precio=" . urlencode($precio);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios & Experiencias - LUMÉA</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <style>
        .servicios-container { padding: 60px 8%; }
        .main-title { text-align: center; font-size: 38px; margin-bottom: 10px; color: #111; }
        .subtitle { text-align: center; color: #777; font-size: 15px; margin-bottom: 50px; }
        .grid-catalogo { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 35px; }
        .servicio-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-premium);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .servicio-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-hover); border-color: rgba(138, 111, 191, 0.3); }
        .servicio-card img { width: 100%; height: 240px; object-fit: cover; display: block; border-bottom: 1px solid rgba(138, 111, 191, 0.05); transition: transform 0.5s ease; }
        .servicio-card:hover img { transform: scale(1.03); }
        .servicio-info { padding: 24px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .servicio-textos h3 { font-family: 'Playfair Display', serif; font-size: 20px; color: #222; margin-bottom: 8px; }
        .servicio-textos .descripcion { font-size: 13.5px; color: #777; margin-bottom: 12px; min-height: 40px; }
        .servicio-compra { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 1px dashed rgba(138, 111, 191, 0.15); }
        .precio-tag { font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 600; color: var(--lila-principal); }
        .btn-agregar { display: inline-block; padding: 10px 22px; background: var(--lila-clarito); color: var(--lila-principal); border: 1px solid rgba(138, 111, 191, 0.2); border-radius: 12px; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: all 0.3s ease; }
        .btn-agregar:hover { background: var(--lila-principal); color: #ffffff; box-shadow: 0 4px 12px rgba(138, 111, 191, 0.2); transform: translateY(-2px); }
        .seccion-separador { font-family: 'Playfair Display', serif; text-align: center; font-size: 34px; margin: 80px 0 10px 0; color: #111; }
    </style>
</head>
<body>

<div class="banner-bienvenida">
    <?php if (isset($_SESSION['login'])): ?>
        ✨ ¡Hola de nuevo, <span class="user-destacado"><?php echo htmlspecialchars($_SESSION['login']); ?></span>! Qué bueno tenerte aquí.
        <?php if ($_SESSION['login'] === 'admin'): ?>
            <a href="admin.php">Panel de Control ⚙️</a>
        <?php endif; ?>
        <a href="logout.php" style="color: #ff4d6d; margin-left: 15px;">Cerrar Sesión 🚪</a>
    <?php else: ?>
        ✨ Descubre tu luz interior con LÚMEA. ¿Ya eres parte de nuestra comunidad? 
        <a href="login.php">Iniciar Sesión 💜</a> o <a href="registro.php">Crear Cuenta ✨</a>
    <?php endif; ?>
</div>

<?php include("navbar.php"); ?>
<a href="carrito.php" class="carrito-float">🛒</a>

<section class="banner-movimiento" style="background: linear-gradient(135deg, #8A6FBF, #222); padding: 70px 20px; text-align: center;">
    <h1 class="titulo-seccion" style="color: white; margin-bottom: 5px;" data-aos="fade-down">Nuestras Experiencias</h1>
    <p style="color: rgba(255,255,255,0.8); font-size: 16px; font-weight: 300;" data-aos="fade-up" data-aos-delay="200">Tratamientos de alta gama diseñados para equilibrar tu cuerpo, mente y alma.</p>
</section>

<div class="servicios-container">
    <h1 class="main-title" data-aos="fade-up">Nuestros Servicios ✨</h1>
    <p class="subtitle" data-aos="fade-up" data-aos-delay="100">Tratamientos individuales diseñados para tu bienestar integral</p>

    <div class="grid-catalogo">
        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="100">
            <img src="imagenes/limpieza.jpeg" alt="Limpieza Facial">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Limpieza Facial Profunda</h3>
                    <p class="descripcion">Renovación cutánea con exfoliación y nutrición celular.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 150</span>
                    <a href="<?php echo urlCarrito('Limpieza Facial Profunda', 150); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="200">
            <img src="imagenes/pestañas.jpeg" alt="Lifting de Pestañas">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Lifting de Pestañas</h3>
                    <p class="descripcion">Elevación y curvatura natural para una mirada radiante.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 100</span>
                    <a href="<?php echo urlCarrito('Lifting de Pestañas', 100); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="300">
            <img src="imagenes/manicure.jpeg" alt="Manicure Gel">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Manicure Gel</h3>
                    <p class="descripcion">Esmaltado de alta durabilidad con acabado espejo premium.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 80</span>
                    <a href="<?php echo urlCarrito('Manicure Gel', 80); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="400">
            <img src="imagenes/masaje.jpeg" alt="Masaje Relajante">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Masaje Relajante</h3>
                    <p class="descripcion">Terapia corporal completa descontracturante y antiestrés.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 150</span>
                    <a href="<?php echo urlCarrito('Masaje Relajante', 150); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="500">
            <img src="imagenes/laminado.jpeg" alt="Laminado de Cejas">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Laminado de Cejas</h3>
                    <p class="descripcion">Perfilado integral, sombreado y diseño con hilo o cera.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 100</span>
                    <a href="<?php echo urlCarrito('Laminado de Cejas', 100); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="600">
            <img src="imagenes/profesional.jpeg" alt="Maquillaje Profesional">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Maquillaje Profesional</h3>
                    <p class="descripcion">Preparación hidronutritiva de piel y colocación de pestañas 3D.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 250</span>
                    <a href="<?php echo urlCarrito('Maquillaje Profesional', 250); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="700">
            <img src="imagenes/pedicure.jpeg" alt="Pedicura Spa">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Pedicura Spa</h3>
                    <p class="descripcion">Exfoliación profunda orgánica, masaje relajante y esmaltado.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 110</span>
                    <a href="<?php echo urlCarrito('Pedicura Spa', 110); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>
    </div>

    <h2 class="seccion-separador" data-aos="fade-up">Nuestros Combos 🎁</h2>
    <p class="subtitle" data-aos="fade-up" data-aos-delay="100">Rituales combinados diseñados para potenciar tu experiencia wellness</p>

    <div class="grid-catalogo">
        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="100">
            <img src="imagenes/regalo.jpeg" alt="Combo Regalo para Ti">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Combo: Regalo para Ti</h3>
                    <p class="descripcion">Masaje corporal completo + Facial Profundo + Mascarilla colágeno.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 280</span>
                    <a href="<?php echo urlCarrito('Combo Regalo para Ti', 280); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="200">
            <img src="imagenes/evento.jpeg" alt="Lista para el Evento">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Combo: Lista para el Evento</h3>
                    <p class="descripcion">Maquillaje social de larga duración + Lifting de pestañas + Peinado.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 350</span>
                    <a href="<?php echo urlCarrito('Combo Lista para el Evento', 350); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="300">
            <img src="imagenes/muÑeca.jpeg" alt="Mirada de Muñeca">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Combo: Mirada de Muñeca</h3>
                    <p class="descripcion">Diseño y laminado avanzado de cejas + Lifting con tinte orgánico.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 180</span>
                    <a href="<?php echo urlCarrito('Combo Mirada de Muñeca', 180); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>

        <div class="servicio-card" data-aos="zoom-in" data-aos-delay="400">
            <img src="imagenes/mimos.jpeg" alt="Manos y Mimos">
            <div class="servicio-info">
                <div class="servicio-textos">
                    <h3>Combo: Manos y Mimos</h3>
                    <p class="descripcion">Manicura completa en gel + Masaje de hidratación profunda con aceites.</p>
                </div>
                <div class="servicio-compra">
                    <span class="precio-tag">S/ 110</span>
                    <a href="<?php echo urlCarrito('Combo Manos y Mimos', 110); ?>" class="btn-agregar">Agregar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="testimonios" style="background: #ffffff; border-top: 1px solid var(--border); margin-top: 80px;">
    <h2 class="titulo-seccion" data-aos="fade-up">La Experiencia LUMÉA</h2>
    <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-top: 40px;">
        <div class="testimonio" style="width: 280px;" data-aos="fade-up" data-aos-delay="100">
            <p style="font-size: 40px;">🛡️</p>
            <h4 style="margin: 10px 0; font-family:'Playfair Display'; font-size: 18px;">Garantía de Bioseguridad</h4>
            <p style="font-size: 13px; color:#666;">Herramientas 100% esterilizadas y protocolos médicos para tu total tranquilidad.</p>
        </div>
        <div class="testimonio" style="width: 280px;" data-aos="fade-up" data-aos-delay="200">
            <p style="font-size: 40px;">🌿</p>
            <h4 style="margin: 10px 0; font-family:'Playfair Display'; font-size: 18px;">Insumos Orgánicos</h4>
            <p style="font-size: 13px; color:#666;">Cuidamos de ti utilizando marcas cruelty-free y extractos naturales certificados.</p>
        </div>
        <div class="testimonio" style="width: 280px;" data-aos="fade-up" data-aos-delay="300">
            <p style="font-size: 40px;">✨</p>
            <h4 style="margin: 10px 0; font-family:'Playfair Display'; font-size: 18px;">Atención Personalizada</h4>
            <p style="font-size: 13px; color:#666;">Especialistas dedicadas a diseñar tratamientos a la medida de tus necesidades.</p>
        </div>
    </div>
</section>

<footer>
    <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 10px;">LUMÉA ✨ Belleza & Bienestar</h3>
    <p style="font-size: 14px; opacity: 0.8;">Realza tu belleza con experiencias premium diseñadas para consentirte.</p>
    <br>
    <p style="font-size: 12px; opacity: 0.6;">© <?php echo date("Y"); ?> LUMÉA - Todos los derechos reservados.</p>
</footer>

<?php 
if(file_exists("chat_ui.php")) { 
    include("chat_ui.php"); 
} 
?>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ 
        duration: 1000, 
        once: true 
    });
</script>
</body>
</html>