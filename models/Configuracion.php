<?php
declare(strict_types=1);

/* Configuración global (almacén clave/valor). */
final class Configuracion extends Model
{
    protected string $table = 'configuracion';
    protected string $pk = 'clave';

    /** Devuelve toda la config como array asociativo clave => valor. */
    public function all(string $orderBy = null): array
    {
        $rows = $this->db()->query("SELECT clave, valor FROM configuracion")->fetchAll();
        $out = [];
        foreach ($rows as $r) $out[$r['clave']] = $r['valor'];
        return $out;
    }

    public function get(string $clave, ?string $default = null): ?string
    {
        $r = $this->findBy('clave', $clave);
        return $r['valor'] ?? $default;
    }

    /** Inserta o actualiza (upsert). */
    public function set(string $clave, ?string $valor): void
    {
        $this->db()->prepare(
            "INSERT INTO configuracion (clave, valor) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE valor = VALUES(valor)"
        )->execute([$clave, $valor]);
    }

    public function setMany(array $pairs): void
    {
        foreach ($pairs as $k => $v) $this->set($k, is_string($v) ? $v : (string)$v);
    }
}
