<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HabilidadTipoHabilidad extends Model
{
    use HasFactory;

    // Nombre de la tabla (si no sigue la convención de plural en inglés)
    protected $table = 'habilidad_tipo_habilidad';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_habilidad',
        'id_tipo_habilidad',
    ];

    // Relaciones
    public function habilidad()
    {
        return $this->belongsTo(Habilidad::class, 'id_habilidad');
    }

    public function tipoHabilidad()
    {
        return $this->belongsTo(TipoHabilidad::class, 'id_tipo_habilidad');
    }
}
