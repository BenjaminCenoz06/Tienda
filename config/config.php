<?php
/* ============================================================
   config.php · Configuración central del sistema
   Editá las credenciales de la base de datos según tu servidor.
   ============================================================ */

declare(strict_types=1);

/* ---------- Base de datos (valores por defecto de XAMPP) ---------- */
define('DB_HOST', is_file('/.dockerenv') ? 'db' : '127.0.0.1');
const DB_NAME = 'mariagracia';
const DB_USER = 'root';
const DB_PASS = '';          // XAMPP suele venir sin contraseña
const DB_CHARSET = 'utf8mb4';

/* ---------- Aplicación ---------- */
const APP_NAME = 'María Gracia · Admin';

/* URL base del proyecto (ajustar si la carpeta cambia).
   Ej: si abrís http://localhost/Tienda/  → '/Tienda' */
define('BASE_URL', is_file('/.dockerenv') ? '' : '/Tienda');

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

/* ---------- Errores: visibles en desarrollo ---------- */
error_reporting(E_ALL);
ini_set('display_errors', '1');   // poné '0' en producción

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
