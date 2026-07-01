<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'banners'; $pageTitle = 'Banners'; $pageScript = 'banners.js';
include 'partials/head.php';
?>
<div class="panel">
  <div class="panel__head">
    <span class="panel__title">Banners del Home</span>
    <button class="btn btn-dark" id="btnNuevo"><i class="fa-solid fa-plus"></i> Nuevo banner</button>
  </div>
  <div class="table-wrap">
    <table class="table" id="tblBanners" style="width:100%">
      <thead><tr><th></th><th>Título</th><th>Subtítulo</th><th>Botón</th><th>Orden</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalBanner" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form id="formBanner">
    <div class="modal-header"><h5 class="modal-title">Banner</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="id">
      <div class="field mb"><span>Imagen</span>
        <input name="imagen" id="bImagen" placeholder="URL o subí un archivo">
        <input type="file" id="bFile" accept="image/*" class="mt">
        <img id="bPreview" class="mt" style="max-height:120px;border-radius:8px;display:none">
      </div>
      <div class="field mb"><span>Título</span><input name="titulo"></div>
      <div class="field mb"><span>Subtítulo</span><input name="subtitulo"></div>
      <div class="field mb"><span>Texto del botón</span><input name="texto_boton" placeholder="Comprar ahora"></div>
      <div class="field mb"><span>Link</span><input name="link" placeholder="productos.html"></div>
      <div class="form-grid">
        <div class="field"><span>Orden</span><input type="number" name="orden" value="0"></div>
        <div class="field"><span>&nbsp;</span><label class="switch"><input type="checkbox" name="activo" checked> Activo</label></div>
        <div class="field"><span>Desde (opcional)</span><input type="date" name="fecha_inicio"></div>
        <div class="field"><span>Hasta (opcional)</span><input type="date" name="fecha_fin"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
      <button type="submit" class="btn btn-dark">Guardar</button>
    </div>
  </form>
</div></div></div>

<?php include 'partials/foot.php'; ?>
