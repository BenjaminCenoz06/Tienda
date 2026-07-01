<?php
/* ============================================================
   setup.php · Crea el usuario administrador inicial (correr UNA vez)
   Abrí: http://localhost/Tienda/admin/setup.php
   Luego, por seguridad, podés borrar este archivo.
   ============================================================ */
require_once dirname(__DIR__) . '/config/config.php';

$usuario = new Usuario();
$email = 'admin@mariagracia.com';
$pass  = 'admin123';

$existe = $usuario->findBy('email', $email);
if ($existe) {
    $msg = 'El usuario administrador ya existe (' . e($email) . '). No se hizo ningún cambio.';
} else {
    $usuario->crear('Administrador', $email, $pass, 'admin');
    $msg = 'Usuario administrador creado correctamente.';
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><title>Setup · María Gracia Admin</title>
<style>body{font-family:system-ui,sans-serif;max-width:560px;margin:8vh auto;padding:0 1rem;color:#1f1f1f}
.box{border:1px solid #ececec;border-radius:12px;padding:2rem;box-shadow:0 8px 30px rgba(0,0,0,.06)}
code{background:#f8f8f8;padding:.15rem .4rem;border-radius:4px}
a{color:#a78e75}</style></head>
<body>
  <div class="box">
    <h1>✔ Setup</h1>
    <p><?= $msg ?></p>
    <p><strong>Datos de acceso:</strong><br>
       Email: <code><?= e($email) ?></code><br>
       Contraseña: <code><?= e($pass) ?></code></p>
    <p>⚠️ Cambiá esta contraseña después del primer ingreso, en <em>Usuarios</em>.</p>
    <p><a href="login.php">→ Ir al login del panel</a></p>
  </div>
</body></html>
