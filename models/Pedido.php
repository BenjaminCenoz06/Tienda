<?php
declare(strict_types=1);

final class Pedido extends Model
{
    protected string $table = 'pedidos';
    protected array $fillable = ['codigo','cliente_id','total','estado','metodo_pago','notas'];

    public const ESTADOS = ['pendiente','pagado','preparando','enviado','entregado','cancelado'];

    public function listAdmin(): array
    {
        return $this->db()->query(
            "SELECT pe.*, cl.nombre AS cliente, cl.email AS cliente_email
             FROM pedidos pe
             LEFT JOIN clientes cl ON cl.id = pe.cliente_id
             ORDER BY pe.creado_en DESC"
        )->fetchAll();
    }

    public function detalle(int $pedidoId): array
    {
        $st = $this->db()->prepare("SELECT * FROM detalle_pedidos WHERE pedido_id = ?");
        $st->execute([$pedidoId]);
        return $st->fetchAll();
    }

    public function setEstado(int $id, string $estado): bool
    {
        if (!in_array($estado, self::ESTADOS, true)) return false;
        return $this->update($id, ['estado' => $estado]);
    }

    public function stats(): array
    {
        $pdo = $this->db();
        return [
            'total'       => (int)$pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn(),
            'pendientes'  => (int)$pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado='pendiente'")->fetchColumn(),
            'ingresos'    => (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado IN ('pagado','enviado','entregado')")->fetchColumn(),
            'ingresos_mes'=> (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado IN ('pagado','enviado','entregado') AND MONTH(creado_en)=MONTH(CURDATE()) AND YEAR(creado_en)=YEAR(CURDATE())")->fetchColumn(),
        ];
    }

    /** Ingresos de los últimos 6 meses para Chart.js. */
    public function ingresosPorMes(): array
    {
        $sql = "SELECT DATE_FORMAT(creado_en,'%Y-%m') AS mes, COALESCE(SUM(total),0) AS total
                FROM pedidos
                WHERE estado IN ('pagado','enviado','entregado')
                  AND creado_en >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                GROUP BY mes ORDER BY mes ASC";
        return $this->db()->query($sql)->fetchAll();
    }
}
