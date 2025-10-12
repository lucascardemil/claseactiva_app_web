<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eje extends Model
{
    protected $table = 'ejes';

    protected $fillable = [
        'nombre',
    ];

    public function asignaturas()
    {
        return $this->belongsToMany(
            Asignatura::class,
            'asignatura_eje',
            'id_eje',
            'id_asignatura'
        );
    }

    public function objetivosAprendizaje()
    {
        return $this->belongsToMany(
            ObjetivoAprendizaje::class,
            'eje_objetivo_aprendizaje',
            'id_eje',                  
            'id_objetivo_aprendizaje'
        );
    }
}
