<?php
/* /api/promociones.php · list_admin · save · delete (admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

require_api_login();
$promo = new Promocion();
$action = input('action', 'list_admin');

switch ($action) {
    case 'list_admin':
        json_ok($promo->listAdmin());

    case 'save':
        csrf_verify();
        $id = (int)input('id', 0);
        $nombre = trim((string)input('nombre'));
        if ($nombre === '') json_error('El nombre es obligatorio.');
        $data = [
            'nombre'       => $nombre,
            'tipo'         => input('tipo') === 'monto' ? 'monto' : 'porcentaje',
            'valor'        => (float)input('valor', 0),
            'alcance'      => in_array(input('alcance'), ['producto','categoria','todo'], true) ? input('alcance') : 'producto',
            'categoria_id' => (int)input('categoria_id') ?: null,
            'fecha_inicio' => input('fecha_inicio') ?: null,
            'fecha_fin'    => input('fecha_fin') ?: null,
            'activo'       => (int)(bool)input('activo', 1),
        ];
        $id > 0 ? $promo->update($id, $data) : $id = $promo->create($data);

        $productos = json_decode((string)input('productos', '[]'), true) ?: [];
        $promo->setProductos($id, $productos);

        json_ok(['id' => $id], 'Promoción guardada.');

    case 'delete':
        csrf_verify();
        $promo->delete((int)input('id'));
        json_ok([], 'Promoción eliminada.');

    default:
        json_error('Acción no válida.', 400);
}
