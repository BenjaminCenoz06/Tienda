<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'promociones'; $pageTitle = 'Promociones'; $pageScript = 'promociones.js';
$categorias = (new Categoria())->ordered();
include 'partials/head.php';
?>
<div class="panel">
  <div class="panel__head">
    <span class="panel__title">Promociones y descuentos</span>
    <button class="btn btn-dark" id="btnNueva"><i class="fa-solid fa-plus"></i> Nueva promoción</button>
  </div>
  <div class="table-wrap">
    <table class="table" id="tblPromos" style="width:100%">
      <thead><tr><th>Nombre</th><th>Tipo</th><th>Valor</th><th>Alcance</th><th>Desde</th><th>Hasta</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalPromo" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form id="formPromo">
    <div class="modal-header"><h5 class="modal-title">Promoción</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="id">
      <div class="field mb"><span>Nombre *</span><input name="nombre" required></div>
      <div class="form-grid">
        <div class="field"><span>Tipo</span><select name="tipo"><option value="porcentaje">Porcentaje (%)</option><option value="monto">Monto fijo ($)</option></select></div>
        <div class="field"><span>Valor</span><input type="number" name="valor" step="0.01" value="0"></div>
        <div class="field"><span>Alcance</span>
          <select name="alcance"><option value="producto">Productos específicos</option><option value="categoria">Una categoría</option><option value="todo">Toda la tienda</option></select></div>
        <div class="field"><span>Categoría</span>
          <select name="categoria_id"><option value="">—</option>
            <?php foreach ($categorias as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?>
          </select></div>
        <div class="field"><span>Desde</span><input type="date" name="fecha_inicio"></div>
        <div class="field"><span>Hasta</span><input type="date" name="fecha_fin"></div>
      </div>
      <div class="field mt"><span>IDs de productos afectados (separados por coma)</span>
        <input name="productos_text" placeholder="Ej: 1, 4, 7"></div>
      <label class="switch mt"><input type="checkbox" name="activo" checked> Activa</label>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
      <button type="submit" class="btn btn-dark">Guardar</button>
    </div>
  </form>
</div></div></div>

<?php include 'partials/foot.php'; ?>
