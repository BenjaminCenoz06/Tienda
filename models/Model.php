<?php
/* ============================================================
   Model.php · Modelo base con CRUD sobre PDO
   Las clases hijas definen $table, $pk y $fillable (whitelist).
   Todo usa prepared statements (anti SQL injection).
   ============================================================ */

declare(strict_types=1);

abstract class Model
{
    protected string $table;
    protected string $pk = 'id';
    /** Columnas permitidas para insert/update (evita mass-assignment). */
    protected array $fillable = [];

    protected function db(): PDO
    {
        return Database::pdo();
    }

    /** Filtra un array de datos dejando sólo columnas permitidas. */
    protected function only(array $data): array
    {
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function all(string $orderBy = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        return $this->db()->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db()->prepare("SELECT * FROM {$this->table} WHERE {$this->pk} = ? LIMIT 1");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function findBy(string $column, mixed $value): ?array
    {
        $st = $this->db()->prepare("SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1");
        $st->execute([$value]);
        return $st->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $data = $this->only($data);
        $cols = array_keys($data);
        $ph   = array_map(fn($c) => ":{$c}", $cols);
        $sql  = "INSERT INTO {$this->table} (" . implode(',', $cols) . ") VALUES (" . implode(',', $ph) . ")";
        $st   = $this->db()->prepare($sql);
        $st->execute($data);
        return (int)$this->db()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $data = $this->only($data);
        if (!$data) return false;
        $set = implode(', ', array_map(fn($c) => "{$c} = :{$c}", array_keys($data)));
        $data['__id'] = $id;
        $sql = "UPDATE {$this->table} SET {$set} WHERE {$this->pk} = :__id";
        return $this->db()->prepare($sql)->execute($data);
    }

    public function delete(int $id): bool
    {
        $st = $this->db()->prepare("DELETE FROM {$this->table} WHERE {$this->pk} = ?");
        return $st->execute([$id]);
    }

    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}" . ($where ? " WHERE {$where}" : '');
        $st = $this->db()->prepare($sql);
        $st->execute($params);
        return (int)$st->fetchColumn();
    }
}
