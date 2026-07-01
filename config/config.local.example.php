<?php
/* ============================================================
   config.local.example.php · PLANTILLA de configuración de producción

   CÓMO USARLA EN EL HOSTING:
   1. Copiá este archivo como  config/config.local.php
   2. Reemplazá los valores con los datos que te da tu hosting
      (en InfinityFree: hPanel → MySQL Databases).
   3. Subí SOLO config.local.php al hosting (config.php lo detecta solo).

   ⚠️ NO subas este archivo con credenciales reales al repositorio.
   ============================================================ */

declare(strict_types=1);

/* --- Datos de la base MySQL (los da tu hosting) --- */
define('DB_HOST', 'sqlXXX.infinityfree.com');   // Host MySQL (NO uses "localhost" en InfinityFree)
define('DB_NAME', 'if0_00000000_mariagracia');  // Nombre de la base
define('DB_USER', 'if0_00000000');              // Usuario MySQL
define('DB_PASS', 'TU_CONTRASEÑA_MYSQL');       // Contraseña MySQL

/* --- El sitio vive en la raíz del dominio, así que sin prefijo --- */
define('BASE_URL', '');

/* --- En producción, ocultá los errores de PHP al público --- */
define('APP_DEBUG', false);
