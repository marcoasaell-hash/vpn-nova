<?php
// cone.php — Conexión segura a MariaDB Cloud Serverless (VPN NOVA)
// Las credenciales se leen SOLO desde variables de entorno.
// Nunca escribas aquí la contraseña real antes de subir a GitHub.

$host       = getenv("DB_HOST");
$port       = (int)(getenv("DB_PORT") ?: 4003);
$usuario    = getenv("DB_USER");
$password   = getenv("DB_PASSWORD");
$base_datos = getenv("DB_NAME");

if (!$host || !$usuario || !$password || !$base_datos) {
    die("Faltan variables de entorno de la base de datos (DB_HOST, DB_USER, DB_PASSWORD, DB_NAME).");
}

$conexion = mysqli_init();

if (!$conexion) {
    die("Error al inicializar MySQLi.");
}

// Habilitar SSL/TLS obligatorio en MariaDB Cloud Serverless
$conexion->ssl_set(NULL, NULL, NULL, NULL, NULL);

if (!$conexion->real_connect($host, $usuario, $password, $base_datos, $port, NULL, MYSQLI_CLIENT_SSL)) {
    die("Error en la conexión: " . mysqli_connect_error());
}

$conexion->set_charset("utf8mb4");
?>
