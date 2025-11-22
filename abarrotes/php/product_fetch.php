<?php
// php/product_fetch.php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$search = $_GET['q'] ?? '';

// Query: productos con categoria
$sql = "SELECT p.id, p.nombre, p.descripcion, p.precio, p.stock, c.nombre AS categoria
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id";

$params = [];
if ($search !== '') {
    $sql .= " WHERE p.nombre LIKE ? OR c.nombre LIKE ?";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}
$sql .= " ORDER BY p.id DESC";

$stmt = $mysqli->prepare($sql);
if ($params) {
    // bind params dynamically (both strings)
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
$productos = $res->fetch_all(MYSQLI_ASSOC);

// Traer categorias
$catRes = $mysqli->query("SELECT id, nombre FROM categorias ORDER BY nombre");
$categorias = $catRes->fetch_all(MYSQLI_ASSOC);

echo json_encode(['productos' => $productos, 'categorias' => $categorias], JSON_UNESCAPED_UNICODE);
