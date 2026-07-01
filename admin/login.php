<?php
require_once dirname(__DIR__) . '/config/config.php';

// Si ya hay sesión, al panel
if (auth_check()) redirect(BASE_URL . '/admin/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        $error = 'Sesión expirada. Recargá e intentá de nuevo.';
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);
        if (auth_login($email, $pass, $remember)) {
            redirect(BASE_URL . '/admin/dashboard.php');
        }
        $error = 'Email o contraseña incorrectos.';
    }
}
$cfg = (new Configuracion())->all();
$tienda = $cfg['tienda_nombre'] ?? 'María Gracia';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ingresar · <?= e($tienda) ?> Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/admin.css?v=20260629">
</head>
<body class="login-page">
  <div class="login-card">
    <div class="login-brand">
      <span class="login-logo">María<span>&nbsp;Gracia</span></span>
      <p>Panel de administración</p>
    </div>

    <?php if ($error): ?>
      <div class="alert"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="on">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

      <label class="field">
        <span>Email</span>
        <div class="input-icon">
          <i class="fa-regular fa-envelope"></i>
          <input type="email" name="email" required autofocus placeholder="admin@mariagracia.com">
        </div>
      </label>

      <label class="field">
        <span>Contraseña</span>
        <div class="input-icon">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="password" id="pass" required placeholder="••••••••">
          <button type="button" class="toggle-pass" aria-label="Mostrar contraseña"><i class="fa-regular fa-eye"></i></button>
        </div>
      </label>

      <div class="login-row">
        <label class="checkbox"><input type="checkbox" name="remember"> Recordarme</label>
        <a href="#" class="muted" onclick="alert('Pedí el restablecimiento al administrador principal.');return false;">¿Olvidaste tu contraseña?</a>
      </div>

      <button type="submit" class="btn btn-dark btn-block">Ingresar</button>
    </form>

    <p class="login-foot muted">© <?= date('Y') ?> <?= e($tienda) ?> · Acceso restringido</p>
  </div>

  <script>
    // Mostrar / ocultar contraseña
    document.querySelector('.toggle-pass').addEventListener('click', function () {
      const i = document.getElementById('pass');
      const eye = this.querySelector('i');
      const show = i.type === 'password';
      i.type = show ? 'text' : 'password';
      eye.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
    });
  </script>
</body>
</html>
