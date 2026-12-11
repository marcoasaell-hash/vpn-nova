# VPN NOVA — Registro e inicio de sesión

Aplicación web en PHP 8.3 + MariaDB Cloud Serverless (SSL/TLS), desplegada con Docker en Render.
Proyecto integrador de Ingeniería de Software II.

## Archivos
| Archivo | Función |
|---|---|
| `Dockerfile` | Imagen `php:8.3-apache` con `mysqli` y puerto `$PORT` de Render |
| `index.php` | Redirige a `login.php` |
| `cone.php` | Conexión MySQLi cifrada (`MYSQLI_CLIENT_SSL`) leyendo variables de entorno |
| `registro.php` | Alta de usuarios con `password_hash()` (hash `$2y$...`) |
| `login.php` | Inicio de sesión con `password_verify()` |
| `panel.php` / `logout.php` | Pantalla tras autenticarse y cierre de sesión |
| `styles.css`, `logo.jpeg` | Estilo e identidad visual de VPN NOVA |
| `database.sql` | Script para crear la tabla `usuarios` |

## Variables de entorno (Render → Environment)
`DB_HOST`, `DB_PORT` (4003), `DB_USER`, `DB_PASSWORD`, `DB_NAME`

Las credenciales **no** están en el código.

## Prueba local
```bash
export DB_HOST=serverless-eu-central-1.sysp0000.db1.skysql.com
export DB_PORT=4003
export DB_USER=tu_usuario
export DB_PASSWORD='tu_contraseña'
export DB_NAME=mi_base_de_datos
php -S localhost:8000
```
