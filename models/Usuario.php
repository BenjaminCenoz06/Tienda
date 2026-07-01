<?php
declare(strict_types=1);

final class Usuario extends Model
{
    protected string $table = 'usuarios';
    protected array $fillable = ['nombre','email','password_hash','rol','activo'];

    public function listAdmin(): array
    {
        return $this->db()->query(
            "SELECT id, nombre, email, rol, activo, creado_en FROM usuarios ORDER BY creado_en DESC"
        )->fetchAll();
    }

    /** Crea un usuario hasheando la contraseña. */
    public function crear(string $nombre, string $email, string $pass, string $rol): int
    {
        return $this->create([
            'nombre'        => $nombre,
            'email'         => $email,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'rol'           => $rol,
            'activo'        => 1,
        ]);
    }

    /** Actualiza; si $pass no está vacío, también cambia la contraseña. */
    public function editar(int $id, array $data, string $pass = ''): bool
    {
        if ($pass !== '') {
            $data['password_hash'] = password_hash($pass, PASSWORD_DEFAULT);
        }
        return $this->update($id, $data);
    }
}
