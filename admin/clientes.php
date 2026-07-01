<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'clientes'; $pageTitle = 'Clientes'; $pageScript = 'clientes.js';
include 'partials/head.php';
?>
<div class="panel">
  <div class="panel__head"><span class="panel__title">Clientes</span>
    <div class="search-box"><i class="fa-solid fa-magnifying-glass"></i>
      <input type="search" id="searchClientes" placeholder="Buscar por nombre, email, ciudad…"></div>
  </div>
  <div class="table-wrap">
    <table class="table" id="tblClientes" style="width:100%">
      <thead><tr><th>Cliente</th><th>Email</th><th>Teléfono</th><th>Ciudad</th><th>Pedidos</th><th>Gastado</th><th>Acciones</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalCliente" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Cliente</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body" id="clienteBody"></div>
</div></div></div>

<?php include 'partials/foot.php'; ?>
