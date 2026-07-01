<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'productos';
$pageTitle = 'Nuevo producto';
$pageScript = 'producto-form.js';

$producto   = null;
$categorias = (new Categoria())->ordered();
$marcas     = (new Marca())->activas();

include 'partials/head.php';
?>
<div class="panel">
  <div class="panel__head"><span class="panel__title">Datos del producto</span>
    <a href="productos.php" class="btn btn-light btn-sm"><i class="fa-solid fa-arrow-left"></i> Volver</a></div>
  <p class="muted mb">Guardá el producto para poder cargar las imágenes.</p>
  <?php include 'partials/producto-form.php'; ?>
</div>
<?php include 'partials/foot.php'; ?>
