<?php
/* ============================================================
   database.php · Conexión PDO (singleton)
   Una sola conexión reutilizable, con prepared statements.
   ============================================================ */

declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    /** Devuelve la conexión PDO (la crea la primera vez). */
    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                die('Error de conexión a la base de datos. Verificá config/config.php. Detalle: '
                    . htmlspecialchars($e->getMessage(), ENT_QUOTES));
            }
        }
        return self::$pdo;
    }
}
