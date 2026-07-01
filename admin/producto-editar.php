<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$producto = (new Producto())->getFull($id);
if (!$producto) { http_response_code(404); }

$page = 'productos';
$pageTitle = $producto ? 'Editar producto' : 'Producto no encontrado';
$pageScript = 'producto-form.js';
$categorias = (new Categoria())->ordered();
$marcas     = (new Marca())->activas();

include 'partials/head.php';
?>
<?php if (!$producto): ?>
  <div class="panel"><p>Producto no encontrado. <a href="productos.php" class="pill">Volver al listado</a></p></div>
<?php else: ?>
  <div class="panel">
    <div class="panel__head">
      <span class="panel__title">Editar: <?= e($producto['nombre']) ?></span>
      <div class="flex gap">
        <a href="../producto.html?id=p<?= (int)$producto['id'] ?>" target="_blank" class="btn btn-light btn-sm"><i class="fa-solid fa-eye"></i> Vista previa</a>
        <a href="productos.php" class="btn btn-light btn-sm"><i class="fa-solid fa-arrow-left"></i> Volver</a>
      </div>
    </div>
    <?php include 'partials/producto-form.php'; ?>
  </div>
<?php endif; ?>
<?php include 'partials/foot.php'; ?>
