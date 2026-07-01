<?php
/* Cabecera + sidebar + topbar del panel.
   Requiere: $page (id de menú activo) y $pageTitle. Config ya cargada y sesión validada. */
$page = $page ?? '';
$pageTitle = $pageTitle ?? 'Panel';
$u = current_user();
$cfg = (new Configuracion())->all();
$tienda = $cfg['tienda_nombre'] ?? 'María Gracia';

$menu = [
    ['dashboard',     'dashboard.php',     'fa-gauge-high',      'Dashboard'],
    ['productos',     'productos.php',     'fa-box-open',        'Productos'],
    ['categorias',    'categorias.php',    'fa-tags',            'Categorías'],
    ['pedidos',       'pedidos.php',       'fa-bag-shopping',    'Pedidos'],
    ['clientes',      'clientes.php',      'fa-users',           'Clientes'],
    ['banners',       'banners.php',       'fa-images',          'Banners'],
    ['promociones',   'promociones.php',   'fa-percent',         'Promociones'],
    ['usuarios',      'usuarios.php',      'fa-user-shield',     'Usuarios'],
    ['configuracion', 'configuracion.php', 'fa-gear',            'Configuración'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> · <?= e($tienda) ?> Admin</title>
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/css/admin.css?v=20260629">
</head>
<body>
<div class="admin-shell">

  <!-- ===== Sidebar ===== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar__brand">
      <a href="dashboard.php" class="sidebar__logo">María<span>&nbsp;Gracia</span></a>
      <button class="sidebar__close" id="sidebarClose" aria-label="Cerrar menú"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <nav class="sidebar__nav">
      <?php foreach ($menu as [$id, $href, $icon, $label]): ?>
        <a href="<?= $href ?>" class="sidebar__link <?= $page === $id ? 'is-active' : '' ?>">
          <i class="fa-solid <?= $icon ?>"></i><span><?= $label ?></span>
        </a>
      <?php endforeach; ?>
      <a href="<?= BASE_URL ?>/index.html" target="_blank" class="sidebar__link">
        <i class="fa-solid fa-store"></i><span>Ver tienda</span>
      </a>
      <a href="logout.php" class="sidebar__link sidebar__link--out">
        <i class="fa-solid fa-right-from-bracket"></i><span>Cerrar sesión</span>
      </a>
    </nav>
  </aside>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- ===== Main ===== -->
  <div class="admin-main">
    <header class="topbar">
      <button class="topbar__menu" id="sidebarToggle" aria-label="Abrir menú"><i class="fa-solid fa-bars"></i></button>
      <h1 class="topbar__title"><?= e($pageTitle) ?></h1>
      <div class="topbar__user">
        <span class="topbar__hello d-none d-sm-inline">Hola, <strong><?= e($u['nombre'] ?? '') ?></strong></span>
        <span class="topbar__avatar"><?= e(strtoupper(substr($u['nombre'] ?? 'A', 0, 1))) ?></span>
      </div>
    </header>

    <main class="admin-content">
