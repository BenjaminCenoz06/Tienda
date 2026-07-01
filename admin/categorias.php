<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'categorias'; $pageTitle = 'Categorías'; $pageScript = 'categorias.js';
include 'partials/head.php';
?>
<div class="panel">
  <div class="panel__head">
    <span class="panel__title">Categorías de la tienda</span>
    <button class="btn btn-dark" id="btnNueva"><i class="fa-solid fa-plus"></i> Nueva categoría</button>
  </div>
  <div class="table-wrap">
    <table class="table" id="tblCategorias" style="width:100%">
      <thead><tr><th></th><th>Nombre</th><th>Slug</th><th>Tagline</th><th>Productos</th><th>Orden</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalCat" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form id="formCat">
    <div class="modal-header"><h5 class="modal-title">Categoría</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="id">
      <div class="field mb"><span>Nombre *</span><input name="nombre" required></div>
      <div class="field mb"><span>Slug</span><input name="slug" placeholder="se-genera-solo"></div>
      <div class="field mb"><span>Tagline</span><input name="tagline"></div>
      <div class="field mb"><span>Ícono (Font Awesome)</span><input name="icono" placeholder="fa-shirt"></div>
      <div class="field mb"><span>Imagen (URL)</span><input name="imagen"></div>
      <div class="field mb"><span>Descripción</span><textarea name="descripcion" rows="2"></textarea></div>
      <div class="field mb"><span>Orden</span><input type="number" name="orden" value="0"></div>
      <label class="switch"><input type="checkbox" name="activo" checked> Activa</label>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
      <button type="submit" class="btn btn-dark">Guardar</button>
    </div>
  </form>
</div></div></div>

<?php include 'partials/foot.php'; ?>
