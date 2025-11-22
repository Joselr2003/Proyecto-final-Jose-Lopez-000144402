<?php
// php/config.php
// Configuración de la base de datos para XAMPP
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; // en XAMPP por defecto suele estar vacío
$DB_NAME = 'tienda_abarrotes';

// Crear conexión
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);

// Si la BD no existe, no panic: intentaremos seleccionarla
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Intentar seleccionar la base de datos
if (!$mysqli->select_db($DB_NAME)) {
    // No existe la DB: la creador podrá usar setup_admin.php o ejecutar db.sql manualmente.
    // No hacemos CREATE automático aquí para evitar cambios inesperados en producción.
    // Para desarrollo usa setup_admin.php
}
$mysqli->set_charset("utf8mb4");
?>
