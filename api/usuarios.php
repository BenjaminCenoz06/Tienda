<?php
/* /api/usuarios.php · list · save · delete (sólo admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

require_api_login();
if (($_SESSION['rol'] ?? '') !== 'admin') json_error('Sólo administradores.', 403);

$usuario = new Usuario();
$action = input('action', 'list');

switch ($action) {
    case 'list':
        json_ok($usuario->listAdmin());

    case 'save':
        csrf_verify();
        $id     = (int)input('id', 0);
        $nombre = trim((string)input('nombre'));
        $email  = trim((string)input('email'));
        $pass   = (string)input('password', '');
        $rol    = input('rol') === 'admin' ? 'admin' : 'empleado';
        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_error('Nombre y email válidos son obligatorios.');
        }
        // email único
        $existe = $usuario->findBy('email', $email);
        if ($existe && (int)$existe['id'] !== $id) json_error('Ese email ya está registrado.');

        if ($id > 0) {
            $usuario->editar($id, ['nombre' => $nombre, 'email' => $email, 'rol' => $rol, 'activo' => (int)(bool)input('activo', 1)], $pass);
        } else {
            if ($pass === '') json_error('La contraseña es obligatoria para un nuevo usuario.');
            $id = $usuario->crear($nombre, $email, $pass, $rol);
        }
        json_ok(['id' => $id], 'Usuario guardado.');

    case 'delete':
        csrf_verify();
        $id = (int)input('id');
        if ($id === (int)$_SESSION['uid']) json_error('No podés eliminar tu propio usuario.');
        $usuario->delete($id);
        json_ok([], 'Usuario eliminado.');

    default:
        json_error('Acción no válida.', 400);
}
