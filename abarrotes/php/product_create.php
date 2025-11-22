<?php
// php/product_create.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido']);
    exit;
}

$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$precio = $_POST['precio'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$categoria_id = $_POST['categoria_id'] ?: null;

if (trim($nombre) === '') {
    echo json_encode(['ok'=>false,'msg'=>'El nombre es obligatorio']);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('ssdii', $nombre, $descripcion, $precio, $stock, $categoria_id);
$ok = $stmt->execute();
if ($ok) {
    echo json_encode(['ok' => true, 'id' => $stmt->insert_id]);
} else {
    echo json_encode(['ok' => false, 'msg' => $mysqli->error]);
}
