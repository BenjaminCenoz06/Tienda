<?php
/* /api/banners.php · active (público) · list_admin · save · delete (admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

$banner = new Banner();
$action = input('action', 'active');

switch ($action) {
    case 'active':
        json_ok($banner->activos());

    case 'list_admin':
        require_api_login();
        json_ok($banner->ordered());

    case 'save':
        require_api_login();
        csrf_verify();
        $id = (int)input('id', 0);
        $data = [
            'titulo'      => input('titulo'),
            'subtitulo'   => input('subtitulo'),
            'texto_boton' => input('texto_boton'),
            'link'        => input('link'),
            'imagen'      => input('imagen'),
            'orden'       => (int)input('orden', 0),
            'activo'      => (int)(bool)input('activo', 1),
            'fecha_inicio'=> input('fecha_inicio') ?: null,
            'fecha_fin'   => input('fecha_fin') ?: null,
        ];
        $id > 0 ? $banner->update($id, $data) : $id = $banner->create($data);
        json_ok(['id' => $id], 'Banner guardado.');

    case 'delete':
        require_api_login();
        csrf_verify();
        $b = $banner->find((int)input('id'));
        if ($b) ImageService::delete($b['imagen']);
        $banner->delete((int)input('id'));
        json_ok([], 'Banner eliminado.');

    default:
        json_error('Acción no válida.', 400);
}
