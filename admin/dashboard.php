<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'dashboard';
$pageTitle = 'Dashboard';
$pageScript = 'dashboard.js';
include 'partials/head.php';
?>

<div class="stat-grid" id="statGrid">
  <div class="stat"><div class="stat__value">…</div><div class="stat__label">Cargando…</div></div>
</div>

<div class="chart-grid section-gap">
  <div class="panel">
    <div class="panel__head"><span class="panel__title">Ingresos · últimos 6 meses</span></div>
    <canvas id="chartIngresos" height="120"></canvas>
  </div>
  <div class="panel">
    <div class="panel__head"><span class="panel__title">Productos por categoría</span></div>
    <canvas id="chartCategorias" height="120"></canvas>
  </div>
</div>

<div class="chart-grid section-gap" style="grid-template-columns:1fr">
  <div class="panel">
    <div class="panel__head"><span class="panel__title">Últimos productos</span>
      <a href="productos.php" class="btn btn-light btn-sm">Ver todos</a></div>
    <div class="table-wrap"><table class="table" id="tblUltimosProductos"><tbody></tbody></table></div>
  </div>
  <div class="panel">
    <div class="panel__head"><span class="panel__title">Últimos pedidos</span>
      <a href="pedidos.php" class="btn btn-light btn-sm">Ver todos</a></div>
    <div class="table-wrap"><table class="table" id="tblUltimosPedidos"><tbody></tbody></table></div>
  </div>
</div>

<?php include 'partials/foot.php'; ?>
