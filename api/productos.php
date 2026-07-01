<?php
/* ============================================================
   /api/productos.php · Endpoint de productos
   Acciones públicas:  list, get
   Acciones admin:     list_admin, search, save, delete, duplicate, stock
   ============================================================ */

require_once dirname(__DIR__) . '/config/config.php';

header('Content-Type: application/json; charset=utf-8');

$action  = input('action', 'list');
$producto = new Producto();

switch ($action) {

    /* ---------- PÚBLICO: lista para la tienda ---------- */
    case 'list':
        json_ok($producto->listPublic());

    /* ---------- PÚBLICO: un producto ---------- */
    case 'get':
        $p = $producto->getPublic((int)input('id'));
        $p ? json_ok($p) : json_error('Producto no encontrado', 404);

    /* ---------- ADMIN: tabla del panel ---------- */
    case 'list_admin':
        require_api_login();
        json_ok($producto->listAdmin());

    /* ---------- ADMIN: búsqueda instantánea ---------- */
    case 'search':
        require_api_login();
        json_ok($producto->search((string)input('q')));

    /* ---------- ADMIN: detalle completo (para editar) ---------- */
    case 'get_full':
        require_api_login();
        $p = $producto->getFull((int)input('id'));
        $p ? json_ok($p) : json_error('Producto no encontrado', 404);

    /* ---------- ADMIN: crear / actualizar ---------- */
    case 'save':
        require_api_login();
        csrf_verify();
        $id   = (int)input('id', 0);
        $name = trim((string)input('nombre'));
        if ($name === '') json_error('El nombre es obligatorio.');

        $data = [
            'sku'            => input('sku') ?: 'MG-' . strtoupper(substr(uniqid(), -6)),
            'nombre'         => $name,
            'slug'           => input('slug') ? slugify((string)input('slug')) : slugify($name),
            'descripcion'    => input('descripcion'),
            'categoria_id'   => (int)input('categoria_id') ?: null,
            'subcategoria_id'=> (int)input('subcategoria_id') ?: null,
            'marca_id'       => (int)input('marca_id') ?: null,
            'precio'         => (float)input('precio', 0),
            'precio_anterior'=> input('precio_anterior') !== '' ? (float)input('precio_anterior') : null,
            'stock'          => (int)input('stock', 0),
            'destacado'      => (int)(bool)input('destacado'),
            'nuevo'          => (int)(bool)input('nuevo'),
            'best_seller'    => (int)(bool)input('best_seller'),
            'oferta'         => (int)(bool)input('oferta'),
            'estado'         => in_array(input('estado'), ['activo','inactivo','borrador'], true) ? input('estado') : 'activo',
            'rating'         => (float)input('rating', 0),
            'reviews'        => (int)input('reviews', 0),
            'meta_titulo'    => input('meta_titulo'),
            'meta_desc'      => input('meta_desc'),
        ];

        if ($id > 0) {
            $producto->update($id, $data);
        } else {
            $id = $producto->create($data);
        }

        // Colores y talles (llegan como JSON)
        $colores = json_decode((string)input('colores', '[]'), true) ?: [];
        $talles  = json_decode((string)input('talles', '[]'), true) ?: [];
        $producto->setColors($id, $colores);
        $producto->setSizes($id, $talles);

        json_ok(['id' => $id], 'Producto guardado correctamente.');

    /* ---------- ADMIN: eliminar ---------- */
    case 'delete':
        require_api_login();
        csrf_verify();
        $id = (int)input('id');
        // borra archivos físicos de imágenes
        foreach ((new Producto())->images($id) as $img) {
            ImageService::delete($img['archivo']);
        }
        $producto->delete($id);
        json_ok([], 'Producto eliminado.');

    /* ---------- ADMIN: duplicar ---------- */
    case 'duplicate':
        require_api_login();
        csrf_verify();
        $newId = $producto->duplicate((int)input('id'));
        $newId ? json_ok(['id' => $newId], 'Producto duplicado.') : json_error('No se pudo duplicar.');

    /* ---------- ADMIN: actualización rápida de stock ---------- */
    case 'stock':
        require_api_login();
        csrf_verify();
        $producto->update((int)input('id'), ['stock' => (int)input('stock', 0)]);
        json_ok([], 'Stock actualizado.');

    default:
        json_error('Acción no válida.', 400);
}
