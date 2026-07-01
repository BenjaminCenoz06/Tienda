<?php
/* ============================================================
   auth.php · Autenticación y sesiones del panel
   ============================================================ */

declare(strict_types=1);

/** Intenta iniciar sesión. Devuelve true/false. */
function auth_login(string $email, string $password, bool $remember = false): bool
{
    $st = Database::pdo()->prepare(
        'SELECT * FROM usuarios WHERE email = ? AND activo = 1 LIMIT 1'
    );
    $st->execute([$email]);
    $user = $st->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    // Rehash si el algoritmo cambió
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        $up = Database::pdo()->prepare('UPDATE usuarios SET password_hash = ? WHERE id = ?');
        $up->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }

    session_regenerate_id(true);
    $_SESSION['uid']  = (int)$user['id'];
    $_SESSION['nombre'] = $user['nombre'];
    $_SESSION['rol']  = $user['rol'];

    if ($remember) {
        // Extiende la cookie de sesión a 30 días
        $params = session_get_cookie_params();
        setcookie(session_name(), session_id(), [
            'expires'  => time() + 60 * 60 * 24 * 30,
            'path'     => $params['path'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    return true;
}

function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function auth_check(): bool
{
    return !empty($_SESSION['uid']);
}

function current_user(): ?array
{
    if (!auth_check()) return null;
    return [
        'id'     => $_SESSION['uid'],
        'nombre' => $_SESSION['nombre'] ?? '',
        'rol'    => $_SESSION['rol'] ?? 'empleado',
    ];
}

/** Protege una página: si no hay sesión, redirige al login. */
function require_login(): void
{
    if (!auth_check()) {
        redirect(BASE_URL . '/admin/login.php');
    }
}

/** Protege una API: si no hay sesión, devuelve 401 JSON. */
function require_api_login(): void
{
    if (!auth_check()) {
        json_error('No autorizado. Iniciá sesión.', 401);
    }
}

/** Sólo admin (para usuarios, configuración, etc.). */
function require_admin(): void
{
    require_login();
    if (($_SESSION['rol'] ?? '') !== 'admin') {
        http_response_code(403);
        die('Acceso restringido a administradores.');
    }
}
