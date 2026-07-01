<?php
require_once dirname(__DIR__) . '/config/config.php';
require_login();
$page = 'configuracion'; $pageTitle = 'Configuración'; $pageScript = 'configuracion.js';
include 'partials/head.php';
?>
<form id="formConfig">
  <div class="panel">
    <div class="panel__head"><span class="panel__title">Datos de la tienda</span>
      <button type="submit" class="btn btn-dark"><i class="fa-solid fa-floppy-disk"></i> Guardar cambios</button></div>
    <div class="form-grid">
      <label class="field"><span>Nombre de la tienda</span><input name="tienda_nombre"></label>
      <label class="field"><span>Descripción</span><input name="tienda_descripcion"></label>
      <label class="field"><span>Email</span><input name="email"></label>
      <label class="field"><span>Teléfono</span><input name="telefono"></label>
      <label class="field"><span>WhatsApp (sólo números)</span><input name="whatsapp" placeholder="543514227763"></label>
      <label class="field"><span>Dirección</span><input name="direccion"></label>
      <label class="field"><span>Horarios</span><input name="horarios"></label>
      <label class="field"><span>Instagram (URL)</span><input name="instagram"></label>
      <label class="field"><span>Facebook (URL)</span><input name="facebook"></label>
      <label class="field"><span>Logo (URL)</span><input name="logo"></label>
    </div>
  </div>

  <div class="panel section-gap">
    <div class="panel__head"><span class="panel__title">Ventas y envíos</span></div>
    <div class="form-grid">
      <label class="field"><span>Envío gratis desde ($)</span><input type="number" name="envio_gratis_desde"></label>
      <label class="field"><span>Cuotas sin interés</span><input type="number" name="cuotas"></label>
      <label class="field"><span>Símbolo de moneda</span><input name="moneda" value="$"></label>
    </div>
  </div>
</form>

<?php include 'partials/foot.php'; ?>
