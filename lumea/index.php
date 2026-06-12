<?php
// 🔒 Iniciar o recuperar la sesión activa antes de cualquier salida HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÉA - Belleza & Bienestar</title>
    
    <link rel="stylesheet" href="estilos.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(to bottom, #fff, #fdf8ff);
            overflow-x: hidden;
        }

        /* 🌟 BARRA SUPERIOR DINÁMICA DE SESIÓN */
        .banner-bienvenida {
            background: rgba(243, 237, 255, 0.9);
            text-align: center;
            padding: 12px 20px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border);
            font-weight: 500;
            position: relative;
            z-index: 1010;
        }

        .banner-bienvenida a {
            color: #8A6FBF;
            text-decoration: none;
            font-weight: 600;
            margin-left: 8px;
            transition: color 0.3s;
        }

        .banner-bienvenida a:hover {
            color: #6e54a4;
            text-decoration: underline;
        }

        .user-destacado {
            color: #8A6FBF;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* HERO */
        .hero {
            height: 100vh;
            position: relative;
            background: url("https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9") center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            transition: background 1s ease-in-out; /* Suaviza el cambio de imágenes */
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .35);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(8px);
            padding: 50px;
            border-radius: 20px;
            color: white;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 60px;
            margin-bottom: 20px;
        }

        .hero-content p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero-content a {
            background: #8A6FBF;
            padding: 15px 30px;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            transition: .4s;
            display: inline-block;
        }

        .hero-content a:hover {
            background: #6e54a4;
        }

        /* ESTADÍSTICAS */
        .estadisticas {
            padding: 80px;
            display: flex;
            justify-content: space-around;
            background: #8A6FBF;
            color: white;
            text-align: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .numero {
            font-size: 50px;
            font-weight: bold;
        }

        /* PROMOCIONES */
        .promos {
            padding: 80px 30px;
            text-align: center;
        }

        .promos h2 {
            font-family: 'Playfair Display', serif;
            font-size: 40px;
            margin-bottom: 50px;
            color: #444;
        }

        .promos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .promo-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
            transition: .5s;
        }

        .promo-card:hover {
            transform: translateY(-10px);
        }

        .promo-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
        }

        .promo-card h3 {
            margin-top: 15px;
        }

        .precio {
            font-weight: bold;
            color: #8A6FBF;
            margin: 10px 0;
            font-size: 1.2rem;
        }

        .btn-agregar {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 20px;
            background: #8A6FBF;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            transition: .4s;
        }

        .btn-agregar:hover {
            background: #6e54a4;
        }

        /* TESTIMONIOS */
        .testimonios {
            padding: 80px 30px;
            background: #faf5ff;
            text-align: center;
        }

        .testimonios h2 {
            font-size: 40px;
            margin-bottom: 50px;
            font-family: 'Playfair Display', serif;
        }

        .testimonio {
            width: 300px;
            display: inline-block;
            margin: 15px;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,.1);
            vertical-align: top;
        }

        /* GALERÍA */
        .galeria {
            padding: 80px 30px;
            text-align: center;
        }

        .galeria h2 {
            font-size: 40px;
            margin-bottom: 40px;
            font-family: 'Playfair Display', serif;
        }

        .galeria-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: auto;
        }

        .galeria-grid img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 20px;
            transition: .5s;
        }

        .galeria-grid img:hover {
            transform: scale(1.05);
        }

        /* MARCAS */
        .marcas {
            padding: 80px 30px;
            text-align: center;
        }

        .marcas h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            margin-bottom: 20px;
        }

        .logos-marcas {
            display: flex;
            justify-content: center;
            gap: 60px;
            flex-wrap: wrap;
            margin-top: 40px;
            align-items: center;
        }

        .logos-marcas img {
            width: 120px;
            opacity: .6;
            transition: .4s;
        }

        .logos-marcas img:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        /* CUENTA REGRESIVA */
        .contador-oferta {
            padding: 80px 30px;
            background: linear-gradient(135deg, #8A6FBF, #D1C4E9);
            color: white;
            text-align: center;
        }

        .contador-oferta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
        }

        .reloj {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .reloj div {
            background: white;
            color: #8A6FBF;
            padding: 25px;
            border-radius: 20px;
            width: 120px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* BENEFICIOS & MARQUEE */
        .beneficios {
            padding: 60px 30px;
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            background: #fff;
        }

        .beneficio {
            padding: 15px 25px;
            background: #faf5ff;
            border-radius: 30px;
            font-weight: 500;
            color: #444;
        }

        .banner-movimiento {
            background: #222;
            color: white;
            padding: 15px 0;
            overflow: hidden;
            white-space: nowrap;
        }

        .marquee {
            display: inline-block;
            animation: marquee 20s linear infinite;
        }

        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        /* UBICACIÓN */
        .ubicacion {
            padding: 80px 30px;
            max-width: 1200px;
            margin: auto;
        }

        .ubicacion h2 {
            text-align: center;
            margin-bottom: 40px;
            font-family: 'Playfair Display', serif;
            font-size: 35px;
        }

        /* BOTONES FLOTANTES */
        .whatsapp {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 65px;
            height: 65px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            color: white;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(0,0,0,.3);
            z-index: 999;
            animation: flotar 2s infinite;
        }

        .boton-arriba {
            position: fixed;
            bottom: 110px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: #8A6FBF;
            color: white;
            border-radius: 50%;
            display: none;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0,0,0,.2);
            z-index: 998;
            transition: .3s;
            font-weight: bold;
        }

        @keyframes flotar {
            50% { transform: translateY(-10px); }
        }

        /* FOOTER */
        footer {
            background: #1f1f1f;
            color: white;
            padding: 50px;
            text-align: center;
        }

        footer h3 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 15px;
        }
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

    <section class="hero">
        <div class="hero-content" data-aos="zoom-in">
            <h1>LUMÉA</h1>
            <p>Belleza y bienestar para resaltar tu mejor versión</p>
            <a href="#promos">Ver Promociones</a>
        </div>
    </section>

    <section class="estadisticas">
        <div class="stat">
            <h2 class="numero" data-numero="500">0</h2>
            <p>Clientes felices</p>
        </div>
        <div class="stat">
            <h2 class="numero" data-numero="25">0</h2>
            <p>Servicios premium</p>
        </div>
        <div class="stat">
            <h2 class="numero" data-numero="5">0</h2>
            <p>Años de experiencia</p>
        </div>
    </section>

    <section class="promos" id="promos">
        <h2 data-aos="fade-up">Promociones Exclusivas ✨</h2>
        <div class="promos-grid">
            <?php
            if(isset($_SESSION['promos']) && !empty($_SESSION['promos'])){
                foreach($_SESSION['promos'] as $id => $promo){
                    echo "
                    <div class='promo-card' data-aos='zoom-in'>
                        <img src='imagenes/".htmlspecialchars($promo['imagen'])."'>
                        <h3>".htmlspecialchars($promo['texto'])."</h3>
                        <p class='precio'>S/ ".htmlspecialchars($promo['precio'])."</p>
                        <a href='carrito.php?add=".urlencode($promo['texto'])."&precio=".urlencode($promo['precio'])."' class='btn-agregar'>
                            Agregar al carrito
                        </a>
                    </div>";
                }
            } else {
                echo "<p style='grid-column: 1/-1;'>Próximamente tendremos promociones 💜</p>";
            }
            ?>
        </div>
    </section>

    <section class="testimonios">
        <h2 data-aos="fade-up">Lo que dicen nuestros clientes</h2>
        <div class="testimonio" data-aos="fade-right">
            <p>⭐⭐⭐⭐⭐</p>
            <p>Excelente atención y resultados increíbles.</p>
            <h4>- María Pérez</h4>
        </div>
        <div class="testimonio" data-aos="fade-up">
            <p>⭐⭐⭐⭐⭐</p>
            <p>El mejor centro de belleza que he visitado.</p>
            <h4>- Andrea López</h4>
        </div>
        <div class="testimonio" data-aos="fade-left">
            <p>⭐⭐⭐⭐⭐</p>
            <p>Ambiente elegante y personal muy amable.</p>
            <h4>- Camila Torres</h4>
        </div>
    </section>

  <section class="galeria">
         <h2 data-aos="fade-up">Experiencias LÚMEA</h2>
        <div class="galeria-grid">
        <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?q=80&w=600&auto=format&fit=crop" alt="Galería 1">
        
        <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=600&auto=format&fit=crop" alt="Galería 2">
        
        <img src="https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?q=80&w=600&auto=format&fit=crop" alt="Galería 3">
        
        <img src="https://images.unsplash.com/photo-1519699047748-de8e457a634e?q=80&w=600&auto=format&fit=crop" alt="Galería 4">
        </div>
    </section>

    <section class="beneficios" data-aos="fade-up">
        <div class="beneficio">🌿 Productos naturales</div>
        <div class="beneficio">💆 Especialistas certificadas</div>
        <div class="beneficio">✨ Atención personalizada</div>
        <div class="beneficio">💜 Ambiente relajante y premium</div>
    </section>

    <section class="banner-movimiento">
        <div class="marquee">
            <span>✨ Descuentos especiales • ✨ Faciales Premium • 💜 Manicure Gel • 🌿 Masajes relajantes • ⭐ Atención exclusiva •  </span>
            <span>✨ Descuentos especiales • ✨ Faciales Premium • 💜 Manicure Gel • 🌿 Masajes relajantes • ⭐ Atención exclusiva •  </span>
        </div>
    </section>

    <section class="marcas" data-aos="fade-up">
        <h2>Trabajamos con marcas premium</h2>
        <div class="logos-marcas">
            <img src="https://cdn.worldvectorlogo.com/logos/loreal-2.svg" alt="Loreal">
            <img src="https://cdn.worldvectorlogo.com/logos/maybelline.svg" alt="Maybelline">
            <img src="https://cdn.worldvectorlogo.com/logos/mac-cosmetics.svg" alt="MAC">
            <img src="https://cdn.worldvectorlogo.com/logos/sephora-1.svg" alt="Sephora">
        </div>
    </section>

    <section class="contador-oferta" data-aos="zoom-in">
        <h2>Oferta especial termina en:</h2>
        <div class="reloj">
            <div><h1 id="dias">00</h1><p>Días</p></div>
            <div><h1 id="horas">00</h1><p>Horas</p></div>
            <div><h1 id="minutos">00</h1><p>Minutos</p></div>
            <div><h1 id="segundos">00</h1><p>Segundos</p></div>
        </div>
    </section>

    <section class="ubicacion" data-aos="fade-up">
        <h2>Encuéntranos</h2>
        <iframe src="https://maps.google.com/maps?q=Lima&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="400" style="border:0;border-radius:20px;" loading="lazy"></iframe>
    </section>

   
    <footer>
        <h3>LÚMEA ✨ Belleza & Bienestar</h3>
        <p>Realza tu belleza con experiencias premium diseñadas para consentirte.</p>
        <br>
        <p>© <?php echo date("Y"); ?> LÚMEA - Todos los derechos reservados.</p>
    </footer>

    <?php 
    if(file_exists("chat_ui.php")) { include("chat_ui.php"); } 
    ?>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200, once: true });

        const numeros = document.querySelectorAll(".numero");
        const iniciarContador = (entries, observer) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    let elemento = entry.target;
                    let inicio = 0;
                    const objetivo = parseInt(elemento.dataset.numero);
                    
                    const contador = setInterval(() => {
                        inicio += Math.ceil(objetivo / 50);
                        if(inicio >= objetivo) {
                            elemento.textContent = objetivo;
                            clearInterval(contador);
                        } else {
                            elemento.textContent = inicio;
                        }
                    }, 30);
                    observer.unobserve(elemento);
                }
            });
        };
        const observerStats = new IntersectionObserver(iniciarContador, { threshold: 0.5 });
        numeros.forEach(num => observerStats.observe(num));

        const imagenes = [
            "https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9",
            "https://images.unsplash.com/photo-1515377905703-c4788e51af15",
            "https://images.unsplash.com/photo-1487412720507-e7ab37603c6f",
            "https://images.unsplash.com/photo-1498842812179-c81beecf902c"
        ];
        let i = 0;
        const hero = document.querySelector(".hero");
        setInterval(() => {
            i = (i + 1) % imagenes.length;
            hero.style.background = `url('${imagenes[i]}') center/cover no-repeat`;
        }, 5000);

        window.addEventListener("scroll", function(){
            let boton = document.querySelector(".boton-arriba");
            boton.style.display = (window.scrollY > 300) ? "flex" : "none";
        });

        let fechaFinal = new Date("December 31, 2026 23:59:59").getTime();
        setInterval(function(){
            let ahora = new Date().getTime();
            let distancia = fechaFinal - ahora;

            if (distancia > 0) {
                document.getElementById("dias").innerHTML = Math.floor(distancia / (1000 * 60 * 60 * 24));
                document.getElementById("horas").innerHTML = Math.floor((distancia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                document.getElementById("minutos").innerHTML = Math.floor((distancia % (1000 * 60 * 60)) / (1000 * 60));
                document.getElementById("segundos").innerHTML = Math.floor((distancia % (1000 * 60)) / 1000);
            }
        }, 1000);
    </script>
</body>
</html>