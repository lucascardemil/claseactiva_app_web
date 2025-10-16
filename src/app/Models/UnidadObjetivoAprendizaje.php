<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadObjetivoAprendizaje extends Model
{
    use HasFactory;

    protected $table = 'unidad_objetivo_aprendizaje';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_unidad',
        'id_objetivo_aprendizaje',
    ];

    // Relaciones
    public function unidad()
    {
        return $this->belongsTo(Unidad::class, 'id_unidad');
    }

    public function objetivoAprendizaje()
    {
        return $this->belongsTo(ObjetivoAprendizaje::class, 'id_objetivo_aprendizaje');
    }
}
