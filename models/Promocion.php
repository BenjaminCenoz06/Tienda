<?php
declare(strict_types=1);

final class Promocion extends Model
{
    protected string $table = 'promociones';
    protected array $fillable = [
        'nombre','tipo','valor','alcance','categoria_id','fecha_inicio','fecha_fin','activo',
    ];

    public function listAdmin(): array
    {
        return $this->db()->query(
            "SELECT pr.*, c.nombre AS categoria,
                    (SELECT GROUP_CONCAT(producto_id)
                     FROM promocion_productos
                     WHERE promocion_id = pr.id) AS productos_ids
             FROM promociones pr
             LEFT JOIN categorias c ON c.id = pr.categoria_id
             ORDER BY pr.creado_en DESC"
        )->fetchAll();
    }

    /** Asocia productos a una promoción (alcance = producto). */
    public function setProductos(int $promoId, array $productoIds): void
    {
        $this->db()->prepare('DELETE FROM promocion_productos WHERE promocion_id = ?')->execute([$promoId]);
        $ins = $this->db()->prepare('INSERT INTO promocion_productos (promocion_id, producto_id) VALUES (?,?)');
        foreach ($productoIds as $pid) {
            if ((int)$pid > 0) $ins->execute([$promoId, (int)$pid]);
        }
    }
}
