<?php
session_start();

// 🔒 PROTEGER ADMIN
if(!isset($_SESSION['login']) || $_SESSION['login'] != "admin"){
    header("Location: index.php");
    exit();
}

// 🗑 ELIMINAR PROMO
if(isset($_GET['eliminarPromo'])){

    $id = $_GET['eliminarPromo'];

    if(isset($_SESSION['promos'][$id])){
        unset($_SESSION['promos'][$id]);
        // Reordenar índices
        $_SESSION['promos'] = array_values($_SESSION['promos']);
    }
}

// 📊 DATOS
$totalReservas = isset($_SESSION['todas_reservas']) ? count($_SESSION['todas_reservas']) : 0;
$totalServicios = 0;

if(isset($_SESSION['todas_reservas'])){
    foreach($_SESSION['todas_reservas'] as $res){
        if(isset($res['servicios'])){
            $totalServicios += count($res['servicios']);
        }
    }
}

$totalUsuarios = isset($_SESSION['usuarios']) ? count($_SESSION['usuarios']) : 1;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin LÚMEA</title>

<link rel="stylesheet" href="estilos.css">

<style>

/* 💜 LAYOUT */
.admin-layout{
    display:flex;
}

/* SIDEBAR GLASS */
.sidebar{
    width:240px;
    min-height:100vh;
    background:rgba(255,255,255,0.6);
    backdrop-filter:blur(12px);
    padding:25px;
    border-right:1px solid #eee;
}

.sidebar h2{
    font-family:'Playfair Display', serif;
    margin-bottom:20px;
}

.sidebar a{
    display:block;
    padding:10px;
    text-decoration:none;
    color:#333;
    border-radius:10px;
    margin-bottom:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#f5f0ff;
}

/* CONTENIDO */
.main{
    flex:1;
    padding:40px;
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

.card{
    background:white;
    border:1px solid #eee;
    padding:25px;
    border-radius:15px;
    text-align:center;
}

.card h3{
    font-weight:300;
}

.card p{
    font-size:28px;
    font-weight:bold;
}

/* SECCIONES */
.section{
    margin-top:40px;
    background:white;
    padding:25px;
    border-radius:15px;
    border:1px solid #eee;
}

/* RESERVAS */
.reserva{
    margin-top:15px;
    padding:15px;
    border-bottom:1px solid #eee;
}

/* BOTÓN */
button{
    background:#D1C4E9;
    border:none;
    padding:10px;
    border-radius:10px;
    cursor:pointer;
}

</style>

</head>

<body>

<div class="admin-layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>LÚMEA</h2>

    <a href="#">📊 Dashboard</a>
    <a href="index.php">🏠 Ir al sitio</a>
    <a href="logout.php">🚪 Cerrar sesión</a>
</div>

<!-- MAIN -->
<div class="main">

<h1>Panel Admin ✨</h1>

<!-- STATS -->
<div class="stats">

    <div class="card">
        <h3>Reservas</h3>
        <p><?php echo $totalReservas; ?></p>
    </div>

    <div class="card">
        <h3>Servicios</h3>
        <p><?php echo $totalServicios; ?></p>
    </div>

    <div class="card">
        <h3>Usuarios</h3>
        <p><?php echo $totalUsuarios; ?></p>
    </div>

</div>

<!-- PROMOS -->
<div class="section">
    <h2>Publicar Promo</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text"
               name="promo"
               placeholder="Ej: Facial Premium 20% OFF"
               required>
        
        <input type="number"
               name="precioPromo"
               placeholder="Precio de la promoción"
               required>

        <input type="file"
               name="imagenPromo"
               accept="image/jpeg,image/png,image/webp"
               required>
        <button name="guardarPromo">
            Publicar promoción
        </button>
    </form>

    
    <?php
    if(isset($_POST['guardarPromo'])){
        $nombreImagen = $_FILES['imagenPromo']['name'];
        move_uploaded_file(
            $_FILES['imagenPromo']['tmp_name'],
            "imagenes/".$nombreImagen
        );
        $_SESSION['promos'][] = [
            "texto" => $_POST['promo'],
            "precio" => $_POST['precioPromo'] ?? '',
            "imagen" => $nombreImagen
        ];
    }
    ?>

    <hr style="margin:20px 0;">

    <h3>Promociones publicadas</h3>

    <?php

    if(isset($_SESSION['promos']) && !empty($_SESSION['promos'])){
        foreach($_SESSION['promos'] as $id => $p){
            echo "<div style='margin-top:15px;
                              padding:15px;
                              border:1px solid #eee;
                              border-radius:10px;'>";
            echo "<img src='imagenes/".$p['imagen']."'
                       style='width:200px;
                       border-radius:10px;'>";
            echo "<p><strong>".$p['texto']."</strong></p>";
            echo "<p style='color:#8A6FBF;'>
                    S/ ".$p['precio']."
                 </p>";
            echo "<a href='admin.php?eliminarPromo=".$id."'
                    onclick=\"return confirm('¿Eliminar promoción?')\"
                    style='background:#ff6b6b;
                            color:white;
                            padding:8px 12px;
                            border-radius:8px;
                            text-decoration:none;'>
                    🗑 Eliminar
                 </a>";
            echo "</div>";
         }
    }else{
         echo "<p>No hay promociones publicadas.</p>";
    }
    ?>
</div>


<!-- RESERVAS -->
<div class="section">
    <h2>Reservas</h2>

    <?php
    if(isset($_SESSION['todas_reservas'])){
        foreach($_SESSION['todas_reservas'] as $res){

            echo "<div class='reserva'>";

            echo "<p><strong>Usuario:</strong> {$res['usuario']}</p>";
            echo "<p><strong>Fecha:</strong> {$res['fecha']}</p>";
            echo "<p><strong>Hora:</strong> {$res['hora']}</p>";

            if(isset($res['servicios'])){
                echo "<p><strong>Servicios:</strong></p>";
                foreach($res['servicios'] as $serv){
                    echo "<p>• {$serv['nombre']} (S/ {$serv['precio']})</p>";
                }
            }

            echo "</div>";
        }
    } else {
        echo "<p>No hay reservas aún</p>";
    }
    ?>

</div>

</div>

</div>

</body>
</html>