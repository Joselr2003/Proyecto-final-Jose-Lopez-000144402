<?php
// dashboard.php
require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/config.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard - Tienda de Abarrotes</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header>
    <h1>Tienda de Abarrotes</h1>
    <div class="user">
      Bienvenido, <?=htmlspecialchars($_SESSION['user_name'])?> |
      <a href="php/logout.php">Cerrar sesión</a>
    </div>
  </header>

  <main class="container">
    <section>
      <h2>Productos</h2>
      <div class="controls">
        <button id="btn-add">Agregar Producto</button>
        <input type="text" id="search" placeholder="Buscar por nombre o categoría">
      </div>

      <table id="productos-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <!-- filas insertadas por JS -->
        </tbody>
      </table>
    </section>
  </main>

  <!-- Modal simple -->
  <div id="modal" class="modal hidden">
    <div class="modal-content">
      <h3 id="modal-title">Agregar Producto</h3>
      <form id="form-product">
        <input type="hidden" name="id" id="prod-id">
        <label>Nombre</label>
        <input type="text" name="nombre" id="prod-nombre" required>
        <label>Descripción</label>
        <textarea name="descripcion" id="prod-desc"></textarea>
        <label>Categoría</label>
        <select name="categoria_id" id="prod-cat"></select>
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" id="prod-precio" required>
        <label>Stock</label>
        <input type="number" name="stock" id="prod-stock" required>
        <div class="modal-actions">
          <button type="submit">Guardar</button>
          <button type="button" id="modal-cancel">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>
