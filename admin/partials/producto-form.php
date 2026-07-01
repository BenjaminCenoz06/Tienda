<?php
/* Formulario de producto (nuevo / editar).
   Espera: $producto (array|null con datos completos), $categorias, $marcas */
$p = $producto ?? [];
$editing = !empty($p['id']);
$val = fn($k, $d = '') => e((string)($p[$k] ?? $d));
$chk = fn($k) => !empty($p[$k]) ? 'checked' : '';
?>
<form id="formProducto" data-id="<?= $editing ? (int)$p['id'] : '' ?>">
  <div class="form-grid">

    <label class="field full"><span>Nombre del producto *</span>
      <input type="text" name="nombre" value="<?= $val('nombre') ?>" required></label>

    <label class="field"><span>SKU</span>
      <input type="text" name="sku" value="<?= $val('sku') ?>" placeholder="Se genera solo si lo dejás vacío"></label>

    <label class="field"><span>Slug (URL)</span>
      <input type="text" name="slug" value="<?= $val('slug') ?>" placeholder="se-genera-del-nombre"></label>

    <label class="field"><span>Categoría</span>
      <select name="categoria_id">
        <option value="">— Sin categoría —</option>
        <?php foreach ($categorias as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ((int)($p['categoria_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>><?= e($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select></label>

    <label class="field"><span>Marca</span>
      <select name="marca_id">
        <option value="">— Sin marca —</option>
        <?php foreach ($marcas as $m): ?>
          <option value="<?= $m['id'] ?>" <?= ((int)($p['marca_id'] ?? 0) === (int)$m['id']) ? 'selected' : '' ?>><?= e($m['nombre']) ?></option>
        <?php endforeach; ?>
      </select></label>

    <label class="field"><span>Precio *</span>
      <input type="number" name="precio" step="0.01" min="0" value="<?= $val('precio', '0') ?>" required></label>

    <label class="field"><span>Precio anterior (tachado)</span>
      <input type="number" name="precio_anterior" step="0.01" min="0" value="<?= $val('precio_anterior') ?>"></label>

    <label class="field"><span>Stock</span>
      <input type="number" name="stock" min="0" value="<?= $val('stock', '0') ?>"></label>

    <label class="field"><span>Estado</span>
      <select name="estado">
        <?php foreach (['activo'=>'Activo','inactivo'=>'Inactivo','borrador'=>'Borrador'] as $k=>$lbl): ?>
          <option value="<?= $k ?>" <?= (($p['estado'] ?? 'activo') === $k) ? 'selected' : '' ?>><?= $lbl ?></option>
        <?php endforeach; ?>
      </select></label>

    <label class="field"><span>Rating (0-5)</span>
      <input type="number" name="rating" step="0.1" min="0" max="5" value="<?= $val('rating', '0') ?>"></label>

    <label class="field"><span>Cant. de reseñas</span>
      <input type="number" name="reviews" min="0" value="<?= $val('reviews', '0') ?>"></label>

    <label class="field full"><span>Descripción</span>
      <textarea name="descripcion" rows="4"><?= $val('descripcion') ?></textarea></label>

    <div class="field full"><span>Atributos</span>
      <div class="switch-row">
        <label class="switch"><input type="checkbox" name="nuevo" <?= $chk('nuevo') ?>> Nuevo ingreso</label>
        <label class="switch"><input type="checkbox" name="best_seller" <?= $chk('best_seller') ?>> Best seller</label>
        <label class="switch"><input type="checkbox" name="oferta" <?= $chk('oferta') ?>> En oferta</label>
        <label class="switch"><input type="checkbox" name="destacado" <?= $chk('destacado') ?>> Destacado</label>
      </div>
    </div>

    <!-- Colores -->
    <div class="field full"><span>Colores</span>
      <div id="coloresList"></div>
      <button type="button" class="btn btn-light btn-sm mt" id="addColor"><i class="fa-solid fa-plus"></i> Agregar color</button>
    </div>

    <label class="field full"><span>Talles (separados por coma)</span>
      <input type="text" name="talles_text" id="tallesText" placeholder="XS, S, M, L"></label>

    <!-- SEO -->
    <label class="field"><span>Meta título (SEO)</span>
      <input type="text" name="meta_titulo" value="<?= $val('meta_titulo') ?>"></label>
    <label class="field"><span>Meta descripción (SEO)</span>
      <input type="text" name="meta_desc" value="<?= $val('meta_desc') ?>"></label>
  </div>

  <div class="flex gap mt" style="justify-content:flex-end">
    <a href="productos.php" class="btn btn-light">Cancelar</a>
    <button type="submit" class="btn btn-dark"><i class="fa-solid fa-floppy-disk"></i> Guardar producto</button>
  </div>
</form>

<?php if ($editing): ?>
<div class="panel section-gap">
  <div class="panel__head"><span class="panel__title">Imágenes</span>
    <span class="muted" style="font-size:.8rem">Arrastrá para reordenar · clic en ★ para marcar principal</span></div>
  <div class="dropzone" id="dropzone">
    <i class="fa-solid fa-cloud-arrow-up fa-xl"></i>
    <p class="mb">Arrastrá imágenes acá o hacé clic para seleccionar</p>
    <input type="file" id="fileInput" accept="image/*" multiple hidden>
  </div>
  <div class="img-list" id="imgList"></div>
</div>
<script>window.__PRODUCTO_ID__ = <?= (int)$p['id'] ?>;
  window.__COLORES__ = <?= json_encode($p['colores'] ?? [], JSON_UNESCAPED_UNICODE) ?>;
  window.__TALLES__  = <?= json_encode($p['talles'] ?? [], JSON_UNESCAPED_UNICODE) ?>;</script>
<?php else: ?>
<script>window.__PRODUCTO_ID__ = 0; window.__COLORES__ = []; window.__TALLES__ = [];</script>
<?php endif; ?>
