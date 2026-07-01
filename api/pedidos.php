<?php
/* /api/pedidos.php · list · detalle · estado (admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

require_api_login();
$pedido = new Pedido();
$action = input('action', 'list');

switch ($action) {
    case 'list':
        json_ok($pedido->listAdmin());

    case 'detalle':
        $id = (int)input('id');
        $p = $pedido->find($id);
        if (!$p) json_error('Pedido no encontrado.', 404);
        $p['items'] = $pedido->detalle($id);
        json_ok($p);

    case 'estado':
        csrf_verify();
        $ok = $pedido->setEstado((int)input('id'), (string)input('estado'));
        $ok ? json_ok([], 'Estado actualizado.') : json_error('Estado inválido.');

    default:
        json_error('Acción no válida.', 400);
}
