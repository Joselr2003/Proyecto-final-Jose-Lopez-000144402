<?php
// index.php - Login simple
session_start();
require_once __DIR__ . '/php/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Buscar usuario
    $stmt = $mysqli->prepare("SELECT id, nombre, email, password FROM usuarios WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        // Comparamos. En db.sql colocamos MD5 para ejemplo; si usas password_hash reemplaza aquí por password_verify.
        $stored = $user['password'];
        // Accept either MD5 or password_hash
        $ok = false;
        if (strlen($stored) === 32) { // MD5
            if (md5($pass) === $stored) $ok = true;
        } else {
            if (password_verify($pass, $stored)) $ok = true;
        }

        if ($ok) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            header('Location: dashboard.php');
            exit;
        }
    }
    $error = 'Credenciales incorrectas';
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login - Tienda de Abarrotes</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="centered">
  <div class="card">
    <h2>Tienda de Abarrotes — Iniciar sesión</h2>
    <?php if($error): ?>
      <div class="error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post" action="">
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Contraseña</label>
      <input type="password" name="password" required>
      <button type="submit">Ingresar</button>
    </form>
    <p>Usuario demo: <strong>admin@abarrotes.local</strong> / contraseña: <strong>admin123</strong></p>
  </div>
</body>
</html>
