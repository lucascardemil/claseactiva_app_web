<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    protected $table = 'indicadores';

    protected $fillable = [
        'descripcion',
    ];

    public function objetivosAprendizaje()
    {
        return $this->belongsToMany(
            ObjetivoAprendizaje::class,
            'indicador_objetivo_aprendizaje',
            'id_indicador',                  
            'id_objetivo_aprendizaje'
        );
    }
}
