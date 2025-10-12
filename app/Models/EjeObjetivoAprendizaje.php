<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EjeObjetivoAprendizaje extends Model
{
    use HasFactory;

    // Nombre de la tabla (si no sigue la convención de plural en inglés)
    protected $table = 'eje_objetivo_aprendizaje';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_eje',
        'id_objetivo_aprendizaje',
    ];

    // Relaciones
    public function eje()
    {
        return $this->belongsTo(Eje::class, 'id_eje');
    }

    public function objetivoAprendizaje()
    {
        return $this->belongsTo(ObjetivoAprendizaje::class, 'id_objetivo_aprendizaje');
    }
}
