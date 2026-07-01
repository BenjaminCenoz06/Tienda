<?php
/* ============================================================
   /api/imagenes.php · Gestión de imágenes de producto (admin)
   Acciones: upload, delete, reorder, main, list
   ============================================================ */

require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

require_api_login();
$action = input('action');
$pdo = Database::pdo();

switch ($action) {

    /* ---------- Subir imagen (con compresión + WebP) ---------- */
    case 'upload':
        csrf_verify();
        $productoId = (int)input('producto_id');
        if ($productoId <= 0) json_error('Producto inválido.');
        if (empty($_FILES['imagen'])) json_error('No se recibió ninguna imagen.');

        try {
            $url = ImageService::save($_FILES['imagen'], 'productos');
        } catch (RuntimeException $e) {
            json_error($e->getMessage());
        }

        // Si es la primera imagen del producto, será la principal
        $count = (new Producto())->images($productoId);
        $principal = empty($count) ? 1 : 0;
        $orden = count($count);

        $st = $pdo->prepare(
            "INSERT INTO imagenes_productos (producto_id, archivo, principal, orden) VALUES (?,?,?,?)"
        );
        $st->execute([$productoId, $url, $principal, $orden]);

        json_ok(['id' => (int)$pdo->lastInsertId(), 'archivo' => $url, 'principal' => $principal], 'Imagen subida.');

    /* ---------- Eliminar imagen ---------- */
    case 'delete':
        csrf_verify();
        $id = (int)input('id');
        $img = $pdo->prepare("SELECT * FROM imagenes_productos WHERE id = ?");
        $img->execute([$id]);
        $row = $img->fetch();
        if (!$row) json_error('Imagen no encontrada.', 404);

        ImageService::delete($row['archivo']);
        $pdo->prepare("DELETE FROM imagenes_productos WHERE id = ?")->execute([$id]);

        // Si era la principal, asciende la primera que quede
        if ($row['principal']) {
            $pdo->prepare(
                "UPDATE imagenes_productos SET principal = 1
                 WHERE producto_id = ? ORDER BY orden ASC LIMIT 1"
            )->execute([$row['producto_id']]);
        }
        json_ok([], 'Imagen eliminada.');

    /* ---------- Reordenar (recibe array de ids) ---------- */
    case 'reorder':
        csrf_verify();
        $orden = json_decode((string)input('orden', '[]'), true) ?: [];
        $st = $pdo->prepare("UPDATE imagenes_productos SET orden = ? WHERE id = ?");
        foreach ($orden as $i => $imgId) $st->execute([$i, (int)$imgId]);
        json_ok([], 'Orden actualizado.');

    /* ---------- Marcar como principal ---------- */
    case 'main':
        csrf_verify();
        $id = (int)input('id');
        $row = $pdo->prepare("SELECT producto_id FROM imagenes_productos WHERE id = ?");
        $row->execute([$id]);
        $pid = (int)$row->fetchColumn();
        if (!$pid) json_error('Imagen no encontrada.', 404);

        $pdo->prepare("UPDATE imagenes_productos SET principal = 0 WHERE producto_id = ?")->execute([$pid]);
        $pdo->prepare("UPDATE imagenes_productos SET principal = 1 WHERE id = ?")->execute([$id]);
        json_ok([], 'Imagen principal actualizada.');

    /* ---------- Listar imágenes de un producto ---------- */
    case 'list':
        json_ok((new Producto())->images((int)input('producto_id')));

    default:
        json_error('Acción no válida.', 400);
}
