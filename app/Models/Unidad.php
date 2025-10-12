<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table = 'unidades';

    protected $fillable = [
        'nombre',
    ];

    public function objetivosAprendizaje()
    {
        return $this->belongsToMany(
            ObjetivoAprendizaje::class, 
            'unidad_objetivo_aprendizaje', 
            'id_unidad', 
            'id_objetivo_aprendizaje');
    }
}
