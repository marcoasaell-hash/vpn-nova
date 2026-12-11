<?php
// login.php — Inicio de sesión VPN NOVA
session_start();

if (isset($_SESSION["usuario"])) {
    header("Location: panel.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "cone.php";

    $nombre = trim($_POST["nombre"] ?? "");
    $pass   = $_POST["password"] ?? "";

    if ($nombre === "" || $pass === "") {
        $mensaje = "Escribe tu usuario y contraseña.";
    } else {
        $stmt = $conexion->prepare(
            "SELECT id, nombre, apellido_paterno, apellido_materno, password FROM usuarios WHERE nombre = ?"
        );
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $res = $stmt->get_result();
        $fila = $res->fetch_assoc();

        if ($fila && password_verify($pass, $fila["password"])) {
            session_regenerate_id(true);
            $_SESSION["id"]       = $fila["id"];
            $_SESSION["usuario"]  = $fila["nombre"];
            $_SESSION["completo"] = $fila["nombre"] . " " . $fila["apellido_paterno"] . " " . $fila["apellido_materno"];
            $stmt->close();
            $conexion->close();
            header("Location: panel.php");
            exit;
        } else {
            $mensaje = "Usuario o contraseña incorrectos.";
        }
        $stmt->close();
    }
    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VPN NOVA · Iniciar sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="topbar">
        <span class="brand">VPN NOVA</span>
        <span class="crumb">Ingeniería de Software II / Proyecto integrador</span>
    </header>

    <main class="wrap">
        <section class="card">
            <img src="logo.jpeg" alt="Logo VPN NOVA" class="logo">
            <p class="eyebrow">CONTROL DE AUTENTICACIÓN</p>
            <h1>Iniciar sesión</h1>
            <p class="sub">Accede para conectar tu túnel cifrado.</p>

            <?php if ($mensaje): ?>
                <div class="alert error"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <label for="nombre">Usuario</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" required>

                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Entrar</button>
            </form>

            <p class="switch">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
        </section>
    </main>

    <footer class="foot">
        <span>Conexión cifrada SSL/TLS · MariaDB Cloud Serverless</span>
        <span>Versión 1.0</span>
    </footer>
</body>
</html>
