<?php
/* /api/clientes.php · list · pedidos (admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

require_api_login();
$cliente = new Cliente();
$action = input('action', 'list');

switch ($action) {
    case 'list':
        json_ok($cliente->listAdmin());

    case 'pedidos':
        $id = (int)input('id');
        $c = $cliente->find($id);
        if (!$c) json_error('Cliente no encontrado.', 404);
        $c['pedidos'] = $cliente->pedidos($id);
        json_ok($c);

    default:
        json_error('Acción no válida.', 400);
}
