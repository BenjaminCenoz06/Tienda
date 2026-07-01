<?php
declare(strict_types=1);

final class Marca extends Model
{
    protected string $table = 'marcas';
    protected array $fillable = ['nombre','slug','activo'];

    public function activas(): array
    {
        return $this->db()->query("SELECT * FROM marcas WHERE activo = 1 ORDER BY nombre")->fetchAll();
    }
}
