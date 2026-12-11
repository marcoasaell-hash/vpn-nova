-- VPN NOVA — Estructura de la base de datos (MariaDB Cloud Serverless)
CREATE DATABASE IF NOT EXISTS mi_base_de_datos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mi_base_de_datos;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  apellido_paterno VARCHAR(100) NOT NULL,
  apellido_materno VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DESCRIBE usuarios;

-- Verificación después de registrar usuarios desde la app:
-- SELECT id, nombre, apellido_paterno, apellido_materno, password, creado_en FROM usuarios;
