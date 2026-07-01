<?php
/* ============================================================
   ImageService.php · Subida de imágenes con compresión + WebP
   Usa la extensión GD (incluida por defecto en XAMPP).
   ============================================================ */

declare(strict_types=1);

final class ImageService
{
    /**
     * Procesa un archivo de $_FILES y lo guarda como WebP optimizado.
     * @param array  $file   entrada de $_FILES['campo']
     * @param string $folder subcarpeta dentro de /uploads (ej: 'productos')
     * @return string  URL pública relativa del archivo guardado
     * @throws RuntimeException con mensaje claro si algo falla
     */
    public static function save(array $file, string $folder = 'productos'): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('No se pudo subir el archivo (código ' . ($file['error'] ?? '?') . ').');
        }
        if ($file['size'] > MAX_UPLOAD_BYTES) {
            throw new RuntimeException('La imagen supera el tamaño máximo permitido.');
        }

        // Validar que sea realmente una imagen
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            throw new RuntimeException('El archivo no es una imagen válida.');
        }
        $mime = $info['mime'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($mime, $allowed, true)) {
            throw new RuntimeException('Formato no permitido. Usá JPG, PNG, WEBP o GIF.');
        }

        if (!function_exists('imagewebp')) {
            // GD sin soporte WebP: guardamos el original
            return self::saveOriginal($file, $folder);
        }

        // Crear el recurso GD según el tipo
        $src = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($file['tmp_name']),
            'image/png'  => imagecreatefrompng($file['tmp_name']),
            'image/webp' => imagecreatefromwebp($file['tmp_name']),
            'image/gif'  => imagecreatefromgif($file['tmp_name']),
            default      => false,
        };
        if (!$src) {
            throw new RuntimeException('No se pudo procesar la imagen.');
        }

        // Redimensionar manteniendo proporción si supera el ancho máximo
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > IMG_MAX_WIDTH) {
            $nh  = (int)round($h * (IMG_MAX_WIDTH / $w));
            $dst = imagecreatetruecolor(IMG_MAX_WIDTH, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, IMG_MAX_WIDTH, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }

        $dir = self::ensureDir($folder);
        $name = self::uniqueName('webp');
        $path = $dir . '/' . $name;

        if (!imagewebp($src, $path, IMG_WEBP_QUALITY)) {
            imagedestroy($src);
            throw new RuntimeException('No se pudo guardar la imagen WebP.');
        }
        imagedestroy($src);

        return UPLOADS_URL . '/' . $folder . '/' . $name;
    }

    /** Borra físicamente un archivo subido (sólo dentro de /uploads). */
    public static function delete(?string $url): void
    {
        if (!$url) return;
        // Sólo borra archivos locales de uploads (no URLs externas)
        if (!str_starts_with($url, UPLOADS_URL)) return;
        $rel  = substr($url, strlen(UPLOADS_URL));
        $path = UPLOADS_PATH . $rel;
        if (is_file($path)) @unlink($path);
    }

    /* ---------- internos ---------- */

    private static function ensureDir(string $folder): string
    {
        $dir = UPLOADS_PATH . '/' . $folder;
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        return $dir;
    }

    private static function uniqueName(string $ext): string
    {
        return date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    }

    private static function saveOriginal(array $file, string $folder): string
    {
        $dir = self::ensureDir($folder);
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg';
        $name = self::uniqueName(strtolower($ext));
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            throw new RuntimeException('No se pudo guardar el archivo.');
        }
        return UPLOADS_URL . '/' . $folder . '/' . $name;
    }
}
