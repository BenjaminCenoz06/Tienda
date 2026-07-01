<?php
/* /api/configuracion.php · get (público, subconjunto) · get_all · save (admin) */
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');

$config = new Configuracion();
$action = input('action', 'get');

/* Claves seguras para exponer a la tienda pública */
const PUBLIC_KEYS = [
    'tienda_nombre','tienda_descripcion','logo','whatsapp','email','telefono',
    'direccion','horarios','instagram','facebook','envio_gratis_desde','cuotas','moneda',
];

switch ($action) {
    case 'get':
        $all = $config->all();
        $pub = array_intersect_key($all, array_flip(PUBLIC_KEYS));
        json_ok($pub);

    case 'get_all':
        require_api_login();
        json_ok($config->all());

    case 'save':
        require_api_login();
        csrf_verify();
        // Guarda todos los campos enviados (excepto el token)
        $pairs = $_POST;
        unset($pairs['csrf'], $pairs['action']);
        $config->setMany($pairs);
        json_ok([], 'Configuración guardada.');

    default:
        json_error('Acción no válida.', 400);
}
