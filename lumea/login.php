<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [
        [
            "usuario" => "admin",
            "clave"   => "1234"
        ]
    ];
}

if (isset($_SESSION['login'])) {
    if ($_SESSION['login'] === "admin") {
        header("Location: admin.php");
        exit();
    } else {
        header("Location: index.php");
        exit();
    }
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $user = trim($_POST['usuario']);
    $pass = trim($_POST['clave']);

    $encontrado = false;

    foreach ($_SESSION['usuarios'] as $u) {
        if (
            isset($u['usuario']) &&
            isset($u['clave']) &&
            $u['usuario'] === $user &&
            $u['clave'] === $pass
        ) {
            $_SESSION['login'] = $u['usuario'];
            $encontrado = true;

            if ($u['usuario'] === "admin") {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }
        }
    }

    if (!$encontrado) {
        $error = "❌ Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - LÚMEA</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .login-container { max-width: 420px; margin: 80px auto; padding: 40px 35px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-radius: 20px; border: 1px solid var(--border); box-shadow: var(--shadow-premium); }
        .login-container h1 { text-align: center; margin-bottom: 25px; font-size: 28px; color: #111; }
        .error { text-align: center; color: #ff4d6d; background: #fff0f3; padding: 10px; border-radius: 10px; font-size: 13.5px; margin-bottom: 20px; font-weight: 500; }
        .info-admin { text-align: center; margin-top: 25px; padding: 15px; background: #fbf9fe; border: 1px dashed rgba(138, 111, 191, 0.25); border-radius: 12px; font-size: 13px; color: #555; }
        .link { text-align: center; margin-top: 20px; font-size: 13.5px; }
        .link a { text-decoration: none; color: var(--lila-strong); font-weight: 500; }
        .link a:hover { color: #6e54a4; text-decoration: underline; }
    </style>
</head>
<body>

<?php include("navbar.php"); ?>

<div class="login-container form-container fade-in">
    <h1>Bienvenida a LÚMEA ✨</h1>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Nombre de usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit" name="login" style="margin-top: 10px;">Ingresar</button>
    </form>

    <div class="link">
        <a href="registro.php">¿No tienes cuenta? Crear una cuenta</a>
    </div>

    <div class="info-admin">
        <strong style="color: var(--lila-strong);">Modo Demo de Pruebas:</strong><br>
        Usuario: admin | Contraseña: 1234
    </div>
</div>

<?php include("chat_ui.php"); ?>
</body>
</html>