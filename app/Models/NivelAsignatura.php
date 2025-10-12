<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelAsignatura extends Model
{
    use HasFactory;

    // Nombre de la tabla (si no sigue la convención de plural en inglés)
    protected $table = 'nivel_asignatura';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_nivel',
        'id_asignatura',
    ];

    // Relaciones
    public function nivel()
    {
        return $this->belongsTo(Nivel::class, 'id_nivel');
    }

    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class, 'id_asignatura');
    }
}
