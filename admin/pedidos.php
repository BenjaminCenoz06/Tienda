<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'pedidos'; $pageTitle = 'Pedidos'; $pageScript = 'pedidos.js';
include 'partials/head.php';
?>
<div class="panel">
  <div class="panel__head"><span class="panel__title">Pedidos</span>
    <div class="search-box"><i class="fa-solid fa-magnifying-glass"></i>
      <input type="search" id="searchPedidos" placeholder="Buscar por código, cliente, estado…"></div>
  </div>
  <div class="table-wrap">
    <table class="table" id="tblPedidos" style="width:100%">
      <thead><tr><th>Código</th><th>Cliente</th><th>Total</th><th>Pago</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalPedido" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Detalle del pedido</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body" id="pedidoBody"></div>
</div></div></div>

<?php include 'partials/foot.php'; ?>
