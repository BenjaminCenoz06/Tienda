<?php
require_once dirname(__DIR__) . '/config/config.php';
require_admin();   // sólo administradores
$page = 'usuarios'; $pageTitle = 'Usuarios'; $pageScript = 'usuarios.js';
include 'partials/head.php';
?>
<div class="panel">
  <div class="panel__head"><span class="panel__title">Usuarios del panel</span>
    <button class="btn btn-dark" id="btnNuevo"><i class="fa-solid fa-plus"></i> Nuevo usuario</button>
  </div>
  <div class="table-wrap">
    <table class="table" id="tblUsuarios" style="width:100%">
      <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th>Alta</th><th>Acciones</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalUser" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form id="formUser">
    <div class="modal-header"><h5 class="modal-title">Usuario</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="id">
      <div class="field mb"><span>Nombre *</span><input name="nombre" required></div>
      <div class="field mb"><span>Email *</span><input type="email" name="email" required></div>
      <div class="field mb"><span>Contraseña <small class="muted">(dejar vacío para no cambiarla)</small></span>
        <input type="password" name="password" placeholder="••••••••"></div>
      <div class="form-grid">
        <div class="field"><span>Rol</span><select name="rol"><option value="empleado">Empleado</option><option value="admin">Administrador</option></select></div>
        <div class="field"><span>&nbsp;</span><label class="switch"><input type="checkbox" name="activo" checked> Activo</label></div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
      <button type="submit" class="btn btn-dark">Guardar</button>
    </div>
  </form>
</div></div></div>

<?php include 'partials/foot.php'; ?>
