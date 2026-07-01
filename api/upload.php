<?php
/* /api/upload.php · Subida genérica de imagen (admin) → devuelve la URL
   Uso: FormData con 'imagen' y opcional 'folder' (banners|categorias|productos) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

require_api_login();
csrf_verify();

$folder = input('folder', 'banners');
if (!in_array($folder, ['banners', 'categorias', 'productos'], true)) $folder = 'banners';

if (empty($_FILES['imagen'])) json_error('No se recibió ninguna imagen.');

try {
    $url = ImageService::save($_FILES['imagen'], $folder);
} catch (RuntimeException $e) {
    json_error($e->getMessage());
}
json_ok(['url' => $url], 'Imagen subida.');
