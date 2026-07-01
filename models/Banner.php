<?php
declare(strict_types=1);

final class Banner extends Model
{
    protected string $table = 'banners';
    protected array $fillable = [
        'titulo','subtitulo','texto_boton','link','imagen','orden','activo','fecha_inicio','fecha_fin',
    ];

    public function ordered(): array
    {
        return $this->all('orden ASC, id ASC');
    }

    /** Banners activos y dentro de fecha (para la tienda pública). */
    public function activos(): array
    {
        $sql = "SELECT * FROM banners
                WHERE activo = 1
                  AND (fecha_inicio IS NULL OR fecha_inicio <= CURDATE())
                  AND (fecha_fin    IS NULL OR fecha_fin    >= CURDATE())
                ORDER BY orden ASC, id ASC";
        $rows = $this->db()->query($sql)->fetchAll();
        // URL absoluta para que la imagen se vea desde otro dominio (Netlify).
        foreach ($rows as &$r) {
            if (isset($r['imagen'])) $r['imagen'] = abs_url($r['imagen']);
        }
        return $rows;
    }
}
