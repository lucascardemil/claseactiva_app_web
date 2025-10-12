<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habilidad extends Model
{
    protected $table = 'habilidades';

    protected $fillable = [
        'descripcion',
    ];

    public function tiposHabilidades()
    {
        return $this->belongsToMany(
            TipoHabilidad::class,
            'habilidad_tipo_habilidad',
            'id_habilidad',
            'id_tipo_habilidad'
        );
    }


    public function objetivosAprendizaje()
    {
        return $this->belongsToMany(
            ObjetivoAprendizaje::class,
            'habilidad_objetivo_aprendizaje',
            'id_habilidad',
            'id_objetivo_aprendizaje'
        );
    }
}
