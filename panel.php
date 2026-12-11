<?php
// panel.php — Pantalla tras iniciar sesión (simulación del estado del túnel)
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

$nombre = htmlspecialchars($_SESSION["completo"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VPN NOVA · Panel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="topbar">
        <span class="brand">VPN NOVA</span>
        <span class="crumb">Sesión: <?= htmlspecialchars($_SESSION["usuario"]) ?> · <a href="logout.php">Cerrar sesión</a></span>
    </header>

    <main class="wrap">
        <section class="card wide">
            <img src="logo.jpeg" alt="Logo VPN NOVA" class="logo">
            <p class="eyebrow">ESTADO DE SESIÓN · AUTENTICADO</p>
            <h1>Bienvenido, <?= $nombre ?></h1>
            <p class="sub">Tu cuenta se validó correctamente contra la base de datos.</p>

            <div class="status">
                <span class="dot"></span>
                <strong>Conexión cifrada y segura</strong>
            </div>

            <div class="grid3">
                <div class="tile"><p class="k">Estado</p><p class="v">PROTEGIDO</p></div>
                <div class="tile"><p class="k">Cifrado</p><p class="v">AES-256</p></div>
                <div class="tile"><p class="k">Fuga DNS</p><p class="v">No detectada</p></div>
            </div>

            <p class="switch"><a href="logout.php">Desconectar y salir</a></p>
        </section>
    </main>

    <footer class="foot">
        <span>Conexión cifrada SSL/TLS · MariaDB Cloud Serverless</span>
        <span>Versión 1.0</span>
    </footer>
</body>
</html>
