<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'productos';
$pageTitle = 'Productos';
$pageScript = 'productos.js';
include 'partials/head.php';
?>

<div class="panel">
  <div class="panel__head">
    <div class="search-box">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="search" id="searchProductos" placeholder="Buscar por nombre, SKU, categoría, marca, color…">
    </div>
    <a href="producto-nuevo.php" class="btn btn-dark"><i class="fa-solid fa-plus"></i> Nuevo producto</a>
  </div>

  <div class="table-wrap">
    <table class="table" id="tblProductos" style="width:100%">
      <thead>
        <tr>
          <th></th><th>Producto</th><th>SKU</th><th>Categoría</th><th>Marca</th>
          <th>Precio</th><th>Anterior</th><th>Stock</th><th>Estado</th><th>Fecha</th><th>Acciones</th>
          <th class="d-none">buscador</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<?php include 'partials/foot.php'; ?>
