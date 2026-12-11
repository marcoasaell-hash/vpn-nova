<?php
// registro.php — Alta de usuarios VPN NOVA
session_start();

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "cone.php";

    $nombre           = trim($_POST["nombre"] ?? "");
    $apellido_paterno = trim($_POST["apellido_paterno"] ?? "");
    $apellido_materno = trim($_POST["apellido_materno"] ?? "");
    $pass             = $_POST["password"] ?? "";
    $pass2            = $_POST["password2"] ?? "";

    if ($nombre === "" || $apellido_paterno === "" || $apellido_materno === "" || $pass === "") {
        $mensaje = "Todos los campos son obligatorios.";
        $tipo = "error";
    } elseif (strlen($pass) < 6) {
        $mensaje = "La contraseña debe tener al menos 6 caracteres.";
        $tipo = "error";
    } elseif ($pass !== $pass2) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipo = "error";
    } else {
        // Verificar que el nombre de usuario no exista (columna UNIQUE)
        $check = $conexion->prepare("SELECT id FROM usuarios WHERE nombre = ?");
        $check->bind_param("s", $nombre);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $mensaje = "El usuario \"" . htmlspecialchars($nombre) . "\" ya está registrado.";
            $tipo = "error";
        } else {
            // Hash seguro: se guarda como $2y$...
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conexion->prepare(
                "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, password) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssss", $nombre, $apellido_paterno, $apellido_materno, $hash);

            if ($stmt->execute()) {
                $mensaje = "Cuenta creada correctamente. Ya puedes iniciar sesión.";
                $tipo = "ok";
            } else {
                $mensaje = "Error al registrar: " . htmlspecialchars($stmt->error);
                $tipo = "error";
            }
            $stmt->close();
        }
        $check->close();
    }
    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VPN NOVA · Crear cuenta</title>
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
            <p class="eyebrow">CAPA 1 · CLIENTE</p>
            <h1>Crear cuenta</h1>
            <p class="sub">Regístrate para acceder a tu red privada virtual.</p>

            <?php if ($mensaje): ?>
                <div class="alert <?= $tipo ?>"><?= $mensaje ?></div>
            <?php endif; ?>

            <form method="POST" action="registro.php" autocomplete="off">
                <label for="nombre">Usuario</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" required>

                <div class="row">
                    <div>
                        <label for="apellido_paterno">Apellido paterno</label>
                        <input type="text" id="apellido_paterno" name="apellido_paterno" maxlength="100" required>
                    </div>
                    <div>
                        <label for="apellido_materno">Apellido materno</label>
                        <input type="text" id="apellido_materno" name="apellido_materno" maxlength="100" required>
                    </div>
                </div>

                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" minlength="6" required>

                <label for="password2">Confirmar contraseña</label>
                <input type="password" id="password2" name="password2" minlength="6" required>

                <button type="submit">Registrarse</button>
            </form>

            <p class="switch">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
        </section>
    </main>

    <footer class="foot">
        <span>Conexión cifrada SSL/TLS · MariaDB Cloud Serverless</span>
        <span>Versión 1.0</span>
    </footer>
</body>
</html>
