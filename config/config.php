<?php
/* ============================================================
   config.php · Configuración central del sistema

   ▸ En LOCAL (XAMPP) funciona con los valores por defecto de abajo.
   ▸ En PRODUCCIÓN (hosting) creá un archivo  config/config.local.php
     que defina DB_HOST, DB_NAME, DB_USER, DB_PASS y BASE_URL.
     Ese archivo NO se sube al repositorio (está en .gitignore).
     Tenés una plantilla en  config/config.local.example.php
   ============================================================ */

declare(strict_types=1);

/* ---------- Overrides de producción (no versionado) ---------- */
if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

/* ---------- Base de datos (por defecto: XAMPP local) ---------- */
if (!defined('DB_HOST'))    define('DB_HOST', is_file('/.dockerenv') ? 'db' : '127.0.0.1');
if (!defined('DB_NAME'))    define('DB_NAME', 'mariagracia');
if (!defined('DB_USER'))    define('DB_USER', 'root');
if (!defined('DB_PASS'))    define('DB_PASS', '');            // XAMPP suele venir sin contraseña
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

/* ---------- Aplicación ---------- */
if (!defined('APP_NAME'))  define('APP_NAME', 'María Gracia · Admin');
/* Mostrar errores en pantalla (poné false en producción una vez que todo ande). */
if (!defined('APP_DEBUG')) define('APP_DEBUG', true);

/* URL base del proyecto (prefijo de la carpeta).
   ▸ XAMPP en http://localhost/Tienda/  → '/Tienda'
   ▸ Dominio en la raíz (hosting)        → ''            */
if (!defined('BASE_URL')) define('BASE_URL', is_file('/.dockerenv') ? '' : '/Tienda');

/* ---------- CORS (solo para la API, permite el fetch desde Netlify) ---------- */
if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/')) {
    /* Los endpoints públicos exponen datos ya públicos; las acciones de
       administración exigen sesión (cookie), que no viaja cross-site sin
       credenciales, por lo que '*' es seguro aquí. */
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
    header('Vary: Origin');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

/* Rutas absolutas del sistema de archivos */
define('ROOT_PATH', dirname(__DIR__));               // .../Tienda
define('UPLOADS_PATH', ROOT_PATH . '/uploads');      // carpeta de imágenes
const UPLOADS_URL = BASE_URL . '/uploads';           // URL pública de uploads

/* Subida de imágenes */
const MAX_UPLOAD_BYTES = 6 * 1024 * 1024;            // 6 MB
const IMG_MAX_WIDTH    = 1200;                        // se redimensiona a este ancho
const IMG_WEBP_QUALITY = 80;

/* ---------- Sesión segura ---------- */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* ---------- Zona horaria ---------- */
date_default_timezone_set('America/Argentina/Cordoba');

/* ---------- Errores ---------- */
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');

/* ---------- Autoloader de modelos (clases en /models) ---------- */
spl_autoload_register(static function (string $class): void {
    $file = ROOT_PATH . '/models/' . $class . '.php';
    if (is_file($file)) require_once $file;
});

/* ---------- Cargar núcleo ---------- */
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/core/helpers.php';
require_once ROOT_PATH . '/core/auth.php';
require_once ROOT_PATH . '/core/ImageService.php';
require_once ROOT_PATH . '/models/Model.php';
