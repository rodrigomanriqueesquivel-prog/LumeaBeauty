<?php
// 🔒 Evitar error de sesión duplicada
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!-- 💜 NAVBAR LÚMEA -->
<nav class="navbar">

    <div class="logo">
        <a href="index.php">LÚMEA</a>
    </div>

    <ul class="menu">
        <li><a href="index.php">Inicio</a></li>
        <li><a href="productos.php">Servicios</a></li>
        <li><a href="contacto.php">Contacto</a></li>
    </ul>

    <div class="acciones">

        <?php if(isset($_SESSION['login'])): ?>

            <span class="user">
                ✨ <?php echo $_SESSION['login']; ?>
            </span>

            <?php if($_SESSION['login'] === "admin"): ?>
                <a href="admin.php" class="btn-nav">Admin</a>
            <?php endif; ?>

            <a href="logout.php" class="btn-nav-outline">Salir</a>

        <?php else: ?>

            <a href="login.php" class="btn-nav-outline">Ingresar</a>
            <a href="registro.php" class="btn-nav">Registrarse</a>

        <?php endif; ?>

    </div>

</nav>

<!-- 💜 ESTILOS NAVBAR PREMIUM -->
<style>

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 40px;
    position:sticky;
    top:0;
    z-index:1000;

    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(12px);

    border-bottom:1px solid #eee;
}

/* LOGO */
.logo a{
    font-family:'Playfair Display', serif;
    font-size:22px;
    text-decoration:none;
    color:#333;
    letter-spacing:2px;
}

/* MENU */
.menu{
    display:flex;
    gap:30px;
    list-style:none;
}

.menu a{
    text-decoration:none;
    color:#555;
    font-weight:300;
    transition:0.3s;
}

.menu a:hover{
    color:#8A6FBF;
}

/* ACCIONES */
.acciones{
    display:flex;
    align-items:center;
    gap:15px;
}

/* USUARIO */
.user{
    font-size:14px;
    color:#666;
}

/* BOTONES */
.btn-nav{
    padding:8px 18px;
    border-radius:20px;
    background:#D1C4E9;
    color:#333;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.btn-nav:hover{
    background:#c3b1e1;
}

.btn-nav-outline{
    padding:8px 18px;
    border-radius:20px;
    border:1px solid #ddd;
    color:#333;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.btn-nav-outline:hover{
    background:#f7f5fb;
}

/* RESPONSIVE */
@media(max-width:768px){

    .navbar{
        flex-direction:column;
        gap:10px;
    }

    .menu{
        flex-wrap:wrap;
        justify-content:center;
    }

}

</style>