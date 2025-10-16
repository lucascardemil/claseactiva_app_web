<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndicadorObjetivoAprendizaje extends Model
{
    use HasFactory;

    // Nombre de la tabla (si no sigue la convención de plural en inglés)
    protected $table = 'indicador_objetivo_aprendizaje';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_indicador',
        'id_objetivo_aprendizaje',
    ];

    // Relaciones
    public function indicador()
    {
        return $this->belongsTo(Indicador::class, 'id_indicador');
    }

    public function objetivoAprendizaje()
    {
        return $this->belongsTo(ObjetivoAprendizaje::class, 'id_objetivo_aprendizaje');
    }
}
