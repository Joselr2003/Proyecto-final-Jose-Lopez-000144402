<?php
// php/setup_admin.php
// Ejecuta el SQL para crear la DB y tablas desde aquí.
// Nota: Este script es para uso de desarrollo en XAMPP.

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'tienda_abarrotes';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
if ($mysqli->connect_error) {
    die("Conexión fallida: " . $mysqli->connect_error);
}

// Leer db.sql
$sql_file = __DIR__ . '/../db.sql';
if (!file_exists($sql_file)) {
    die("No se encontró db.sql. Sube el archivo db.sql en la raíz del proyecto.");
}

$sql = file_get_contents($sql_file);
if ($sql === false) die("No se pudo leer db.sql");

// Ejecuta múltiples queries
if ($mysqli->multi_query($sql)) {
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->next_result());
    echo "Base de datos y tablas creadas/actualizadas correctamente.<br>";
    echo "Usuario admin: admin@abarrotes.local, contraseña: admin123 (cambiar después).<br>";
    echo "<a href='../index.php'>Ir al login</a>";
} else {
    echo "Error al ejecutar db.sql: " . $mysqli->error;
}
$mysqli->close();
?>
