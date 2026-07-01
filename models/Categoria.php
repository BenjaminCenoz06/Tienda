<?php
declare(strict_types=1);

/* Categorías y subcategorías */
final class Categoria extends Model
{
    protected string $table = 'categorias';
    protected array $fillable = [
        'nombre','slug','descripcion','tagline','icono','imagen','orden',
        'meta_titulo','meta_desc','activo',
    ];

    public function ordered(): array
    {
        return $this->all('orden ASC, nombre ASC');
    }

    /** Para la tienda pública (shape de categories.json). */
    public function listPublic(): array
    {
        $rows = $this->db()->query(
            "SELECT * FROM categorias WHERE activo = 1 ORDER BY orden ASC"
        )->fetchAll();
        return array_map(fn($c) => [
            'slug'    => $c['slug'],
            'name'    => $c['nombre'],
            'tagline' => $c['tagline'],
            'icon'    => $c['icono'],
            'image'   => abs_url($c['imagen']),
        ], $rows);
    }

    public function withCounts(): array
    {
        return $this->db()->query(
            "SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id = c.id) AS productos
             FROM categorias c ORDER BY c.orden ASC, c.nombre ASC"
        )->fetchAll();
    }
}
