<?php
/* ============================================================
   helpers.php · Funciones utilitarias y de seguridad
   ============================================================ */

declare(strict_types=1);

/** Escapa salida para evitar XSS. */
function e(?string $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/** Redirige y corta la ejecución. */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/** Respuesta JSON estandarizada para la API. */
function json_response(mixed $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_ok(mixed $data = [], string $msg = ''): never
{
    json_response(['ok' => true, 'msg' => $msg, 'data' => $data]);
}

function json_error(string $msg, int $code = 400): never
{
    json_response(['ok' => false, 'msg' => $msg], $code);
}

/* ---------------- CSRF ---------------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Campo oculto listo para formularios. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Valida el token recibido (POST body o header). Corta si es inválido. */
function csrf_verify(): void
{
    $sent = $_POST['csrf']
        ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)$sent)) {
        json_error('Token CSRF inválido. Recargá la página.', 419);
    }
}

/* ---------------- Entrada ---------------- */

/** Lee y limpia un valor de $_POST/$_GET. */
function input(string $key, mixed $default = ''): mixed
{
    $v = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $v;
}

/** Lee el cuerpo JSON de una petición (para fetch). */
function json_input(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

/* ---------------- Texto ---------------- */

/** Convierte un texto en slug URL-friendly. */
function slugify(string $text): string
{
    $text = (string)preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = (string)preg_replace('~[^-\w]+~', '', $text);
    $text = strtolower(trim($text, '-'));
    return $text ?: 'item-' . substr(md5((string)mt_rand()), 0, 6);
}

/**
 * Convierte una ruta local (ej. "/uploads/x.webp") en URL ABSOLUTA al host
 * actual, para que las imágenes subidas por el admin se vean también cuando
 * la tienda se sirve desde otro dominio (Netlify). Deja intactas las URLs
 * http(s) externas (ej. Unsplash) y los valores vacíos.
 */
function abs_url(?string $path): string
{
    $path = (string)$path;
    if ($path === '' || preg_match('~^https?://~i', $path)) return $path;
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    return $host ? $scheme . '://' . $host . '/' . ltrim($path, '/') : $path;
}

/** Formatea un precio en pesos. */
function money(float|int|string $n, string $cur = '$'): string
{
    return $cur . number_format((float)$n, 0, ',', '.');
}

/** Calcula porcentaje de descuento. */
function discount_pct(float $price, ?float $old): int
{
    return ($old && $old > 0) ? (int)round((1 - $price / $old) * 100) : 0;
}
