<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HabilidadObjetivoAprendizaje extends Model
{
    use HasFactory;

    // Nombre de la tabla (si no sigue la convención de plural en inglés)
    protected $table = 'habilidad_objetivo_aprendizaje';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_habilidad',
        'id_objetivo_aprendizaje',
    ];

    // Relaciones
    public function habilidad()
    {
        return $this->belongsTo(Habilidad::class, 'id_habilidad');
    }
    
    public function objetivoAprendizaje()
    {
        return $this->belongsTo(ObjetivoAprendizaje::class, 'id_objetivo_aprendizaje');
    }
}
