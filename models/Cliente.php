<?php
declare(strict_types=1);

final class Cliente extends Model
{
    protected string $table = 'clientes';
    protected array $fillable = ['nombre','email','telefono','direccion','ciudad','activo'];

    public function listAdmin(): array
    {
        return $this->db()->query(
            "SELECT cl.*,
                    (SELECT COUNT(*) FROM pedidos p WHERE p.cliente_id = cl.id) AS pedidos,
                    (SELECT COALESCE(SUM(total),0) FROM pedidos p WHERE p.cliente_id = cl.id) AS gastado
             FROM clientes cl ORDER BY cl.creado_en DESC"
        )->fetchAll();
    }

    public function pedidos(int $clienteId): array
    {
        $st = $this->db()->prepare("SELECT * FROM pedidos WHERE cliente_id = ? ORDER BY creado_en DESC");
        $st->execute([$clienteId]);
        return $st->fetchAll();
    }
}
