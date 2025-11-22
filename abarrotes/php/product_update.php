<?php
// php/product_update.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$precio = $_POST['precio'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$categoria_id = $_POST['categoria_id'] ?: null;

if ($id <= 0 || trim($nombre) === '') {
    echo json_encode(['ok'=>false,'msg'=>'Datos inválidos']);
    exit;
}

$stmt = $mysqli->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, categoria_id = ? WHERE id = ?");
$stmt->bind_param('ssdi ii', $nombre, $descripcion, $precio, $stock, $categoria_id, $id);

// Debido a limitaciones al pasar tipos, use esta llamada correcta:
$stmt = $mysqli->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, categoria_id = ? WHERE id = ?");
$stmt->bind_param('ssdi ii', $nombre, $descripcion, $precio, $stock, $categoria_id, $id);

// Si el servidor marca error con los tipos 'ssdi ii' (espacio), corregimos a 'ssdiii'
$stmt = $mysqli->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, categoria_id = ? WHERE id = ?");
$stmt->bind_param('ssdiii', $nombre, $descripcion, $precio, $stock, $categoria_id, $id);

$ok = $stmt->execute();
if ($ok) {
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'msg' => $mysqli->error]);
}
