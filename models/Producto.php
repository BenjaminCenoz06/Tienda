<?php
/* ============================================================
   Producto.php · Modelo de productos (con imágenes, colores y talles)
   ============================================================ */

declare(strict_types=1);

final class Producto extends Model
{
    protected string $table = 'productos';
    protected array $fillable = [
        'sku','nombre','slug','descripcion','categoria_id','subcategoria_id','marca_id',
        'precio','precio_anterior','stock','destacado','nuevo','best_seller','oferta',
        'estado','rating','reviews','meta_titulo','meta_desc',
    ];

    /* ---------- Listado para el panel (con datos relacionados) ---------- */
    public function listAdmin(): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca,
                       (SELECT archivo FROM imagenes_productos i
                          WHERE i.producto_id = p.id ORDER BY i.principal DESC, i.orden ASC LIMIT 1) AS imagen,
                       (SELECT GROUP_CONCAT(col.nombre SEPARATOR ' ')
                          FROM producto_colores col WHERE col.producto_id = p.id) AS colores_txt
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                LEFT JOIN marcas m     ON m.id = p.marca_id
                ORDER BY p.creado_en DESC";
        return $this->db()->query($sql)->fetchAll();
    }

    /* ---------- Listado público (shape compatible con la tienda) ---------- */
    public function listPublic(): array
    {
        $sql = "SELECT p.*, c.slug AS categoria_slug, m.nombre AS marca
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                LEFT JOIN marcas m     ON m.id = p.marca_id
                WHERE p.estado = 'activo'
                ORDER BY p.creado_en DESC";
        $rows = $this->db()->query($sql)->fetchAll();
        return array_map(fn($r) => $this->toPublic($r), $rows);
    }

    /* ---------- Un producto completo (panel o tienda) ---------- */
    public function getFull(int $id): ?array
    {
        $row = $this->find($id);
        if (!$row) return null;
        $row['imagenes'] = $this->images($id);
        $row['colores']  = $this->colors($id);
        $row['talles']   = $this->sizes($id);
        return $row;
    }

    public function getPublic(int $id): ?array
    {
        $sql = "SELECT p.*, c.slug AS categoria_slug, m.nombre AS marca
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                LEFT JOIN marcas m ON m.id = p.marca_id
                WHERE p.id = ? LIMIT 1";
        $st = $this->db()->prepare($sql);
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ? $this->toPublic($r) : null;
    }

    /* ---------- Búsqueda instantánea (nombre, sku, categoría, marca, descripción) ---------- */
    public function search(string $term): array
    {
        $like = '%' . $term . '%';
        $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca,
                       (SELECT archivo FROM imagenes_productos i
                          WHERE i.producto_id = p.id ORDER BY i.principal DESC, i.orden ASC LIMIT 1) AS imagen
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                LEFT JOIN marcas m     ON m.id = p.marca_id
                LEFT JOIN producto_colores col ON col.producto_id = p.id
                WHERE p.nombre LIKE :q OR p.sku LIKE :q OR p.descripcion LIKE :q
                   OR c.nombre LIKE :q OR m.nombre LIKE :q OR col.nombre LIKE :q
                GROUP BY p.id
                ORDER BY p.nombre ASC
                LIMIT 50";
        $st = $this->db()->prepare($sql);
        $st->execute([':q' => $like]);
        return $st->fetchAll();
    }

    /* ---------- Relaciones ---------- */
    public function images(int $id): array
    {
        $st = $this->db()->prepare(
            'SELECT * FROM imagenes_productos WHERE producto_id = ? ORDER BY principal DESC, orden ASC'
        );
        $st->execute([$id]);
        return $st->fetchAll();
    }

    public function colors(int $id): array
    {
        $st = $this->db()->prepare('SELECT nombre, hex FROM producto_colores WHERE producto_id = ?');
        $st->execute([$id]);
        return $st->fetchAll();
    }

    public function sizes(int $id): array
    {
        $st = $this->db()->prepare('SELECT talle FROM producto_talles WHERE producto_id = ? ');
        $st->execute([$id]);
        return array_column($st->fetchAll(), 'talle');
    }

    /* ---------- Reemplaza colores / talles de un producto ---------- */
    public function setColors(int $id, array $colors): void
    {
        $this->db()->prepare('DELETE FROM producto_colores WHERE producto_id = ?')->execute([$id]);
        $ins = $this->db()->prepare('INSERT INTO producto_colores (producto_id, nombre, hex) VALUES (?,?,?)');
        foreach ($colors as $c) {
            if (!empty($c['nombre'])) $ins->execute([$id, $c['nombre'], $c['hex'] ?? '#cccccc']);
        }
    }

    public function setSizes(int $id, array $sizes): void
    {
        $this->db()->prepare('DELETE FROM producto_talles WHERE producto_id = ?')->execute([$id]);
        $ins = $this->db()->prepare('INSERT INTO producto_talles (producto_id, talle) VALUES (?,?)');
        foreach ($sizes as $t) {
            $t = trim((string)$t);
            if ($t !== '') $ins->execute([$id, $t]);
        }
    }

    public function duplicate(int $id): int
    {
        $p = $this->getFull($id);
        if (!$p) return 0;
        $data = $this->only($p);
        $data['nombre'] .= ' (copia)';
        $data['sku']    = ($p['sku'] ?? 'SKU') . '-' . substr(uniqid(), -4);
        $data['slug']   = slugify($data['nombre']) . '-' . substr(uniqid(), -4);
        $data['estado'] = 'borrador';
        $newId = $this->create($data);
        // copia imágenes, colores, talles
        foreach ($p['imagenes'] as $img) {
            $this->db()->prepare('INSERT INTO imagenes_productos (producto_id, archivo, principal, orden) VALUES (?,?,?,?)')
                ->execute([$newId, $img['archivo'], $img['principal'], $img['orden']]);
        }
        $this->setColors($newId, $p['colores']);
        $this->setSizes($newId, $p['talles']);
        return $newId;
    }

    /* ---------- Estadísticas para el dashboard ---------- */
    public function stats(): array
    {
        $pdo = $this->db();
        return [
            'total'    => (int)$pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn(),
            'sin_stock'=> (int)$pdo->query("SELECT COUNT(*) FROM productos WHERE stock = 0")->fetchColumn(),
            'oferta'   => (int)$pdo->query("SELECT COUNT(*) FROM productos WHERE oferta = 1")->fetchColumn(),
            'activos'  => (int)$pdo->query("SELECT COUNT(*) FROM productos WHERE estado='activo'")->fetchColumn(),
        ];
    }

    /* ---------- Mapeo DB → shape de la tienda pública ---------- */
    private function toPublic(array $r): array
    {
        $id = (int)$r['id'];
        $imgs = array_column($this->images($id), 'archivo');
        $badge = $r['nuevo'] ? 'new' : ($r['oferta'] ? 'sale' : null);
        return [
            'id'        => 'p' . $id,
            'dbId'      => $id,
            'name'      => $r['nombre'],
            'slug'      => $r['slug'],
            'category'  => $r['categoria_slug'] ?? 'general',
            'price'     => (float)$r['precio'],
            'oldPrice'  => $r['precio_anterior'] !== null ? (float)$r['precio_anterior'] : null,
            'currency'  => '$',
            'badge'     => $badge,
            'bestseller'=> (bool)$r['best_seller'],
            'colors'    => array_map(fn($c) => ['name' => $c['nombre'], 'hex' => $c['hex']], $this->colors($id)),
            'sizes'     => $this->sizes($id),
            'rating'    => (float)$r['rating'],
            'reviews'   => (int)$r['reviews'],
            'images'    => $imgs ? array_map('abs_url', $imgs) : ['https://placehold.co/800x1066?text=Sin+imagen'],
            'description' => $r['descripcion'] ?? '',
        ];
    }
}
