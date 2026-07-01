<?php
/* /api/dashboard.php · estadísticas y datos para gráficos (admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

require_api_login();
$pdo = Database::pdo();

$prodStats  = (new Producto())->stats();
$pedStats   = (new Pedido())->stats();

$cards = [
    'productos'        => $prodStats['total'],
    'productos_activos'=> $prodStats['activos'],
    'sin_stock'        => $prodStats['sin_stock'],
    'en_oferta'        => $prodStats['oferta'],
    'categorias'       => (int)$pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn(),
    'pedidos'          => $pedStats['total'],
    'pedidos_pendientes' => $pedStats['pendientes'],
    'clientes'         => (int)$pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn(),
    'ingresos'         => $pedStats['ingresos'],
    'ingresos_mes'     => $pedStats['ingresos_mes'],
];

// Gráfico: ingresos últimos 6 meses
$ingresos = (new Pedido())->ingresosPorMes();

// Gráfico: productos por categoría
$porCategoria = $pdo->query(
    "SELECT c.nombre, COUNT(p.id) AS total
     FROM categorias c LEFT JOIN productos p ON p.categoria_id = c.id
     GROUP BY c.id ORDER BY c.orden"
)->fetchAll();

// Actividad reciente
$ultimosProductos = $pdo->query(
    "SELECT id, nombre, precio, creado_en FROM productos ORDER BY creado_en DESC LIMIT 5"
)->fetchAll();
$ultimosPedidos = (new Pedido())->listAdmin();
$ultimosPedidos = array_slice($ultimosPedidos, 0, 5);

json_ok([
    'cards'           => $cards,
    'ingresos'        => $ingresos,
    'porCategoria'    => $porCategoria,
    'ultimosProductos'=> $ultimosProductos,
    'ultimosPedidos'  => $ultimosPedidos,
]);
