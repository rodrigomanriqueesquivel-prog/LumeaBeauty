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

$mensaje = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);

    $existe = false;

    foreach ($_SESSION['usuarios'] as $u) {
        if (
            isset($u['usuario']) &&
            strtolower($u['usuario']) === strtolower($usuario)
        ) {
            $existe = true;
            break;
        }
    }

    if ($existe) {
        $error = "❌ El usuario ya existe";
    } else {
        $_SESSION['usuarios'][] = [
            "usuario" => $usuario,
            "clave"   => $clave
        ];
        $mensaje = "✅ Cuenta creada correctamente. Ahora puedes iniciar sesión.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - LÚMEA</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .auth-container { max-width: 420px; margin: 80px auto; padding: 40px 35px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-radius: 20px; border: 1px solid var(--border); box-shadow: var(--shadow-premium); }
        .auth-container h1 { text-align: center; margin-bottom: 25px; font-size: 28px; color: #111; }
        .success { text-align: center; color: #2e7d32; background: #e8f5e9; padding: 12px; border-radius: 10px; font-size: 13.5px; font-weight: 500; margin-bottom: 20px; }
        .error { text-align: center; color: #ff4d6d; background: #fff0f3; padding: 12px; border-radius: 10px; font-size: 13.5px; font-weight: 500; margin-bottom: 20px; }
        .link { text-align: center; margin-top: 20px; font-size: 13.5px; }
        .link a { text-decoration: none; color: var(--lila-strong); font-weight: 500; }
        .link a:hover { color: #6e54a4; text-decoration: underline; }
    </style>
</head>
<body>

<?php include("navbar.php"); ?>

<div class="auth-container form-container fade-in">
    <h1>Crear Cuenta ✨</h1>

    <?php if (!empty($mensaje)): ?>
        <p class="success"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Elige tu nombre de usuario" required>
        <input type="password" name="clave" placeholder="Crea una contraseña segura" required>
        <button type="submit" name="registrar" style="margin-top: 10px;">Registrarme</button>
    </form>

    <div class="link">
        <a href="login.php">¿Ya tienes cuenta? Inicia sesión aquí</a>
    </div>
</div>

<?php include("chat_ui.php"); ?>
</body>
</html>