<?php
/* /api/categorias.php · list (público) · list_admin · save · delete (admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

$cat = new Categoria();
$action = input('action', 'list');

switch ($action) {
    case 'list':
        json_ok($cat->listPublic());

    case 'list_admin':
        require_api_login();
        json_ok($cat->withCounts());

    case 'save':
        require_api_login();
        csrf_verify();
        $id = (int)input('id', 0);
        $nombre = trim((string)input('nombre'));
        if ($nombre === '') json_error('El nombre es obligatorio.');
        $data = [
            'nombre'      => $nombre,
            'slug'        => input('slug') ? slugify((string)input('slug')) : slugify($nombre),
            'descripcion' => input('descripcion'),
            'tagline'     => input('tagline'),
            'icono'       => input('icono'),
            'imagen'      => input('imagen'),
            'orden'       => (int)input('orden', 0),
            'meta_titulo' => input('meta_titulo'),
            'meta_desc'   => input('meta_desc'),
            'activo'      => (int)(bool)input('activo', 1),
        ];
        $id > 0 ? $cat->update($id, $data) : $id = $cat->create($data);
        json_ok(['id' => $id], 'Categoría guardada.');

    case 'delete':
        require_api_login();
        csrf_verify();
        $cat->delete((int)input('id'));
        json_ok([], 'Categoría eliminada.');

    default:
        json_error('Acción no válida.', 400);
}
