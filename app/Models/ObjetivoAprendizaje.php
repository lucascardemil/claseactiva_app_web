<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObjetivoAprendizaje extends Model
{
    protected $table = 'objetivos_aprendizaje';

    protected $fillable = [
        'descripcion',
    ];

    public function ejes()
    {
        return $this->belongsToMany(
            Eje::class,
            'eje_objetivo_aprendizaje',
            'id_objetivo_aprendizaje',
            'id_eje'
        );
    }

    public function indicadores()
    {
        return $this->belongsToMany(
            Indicador::class,
            'indicador_objetivo_aprendizaje',
            'id_objetivo_aprendizaje',
            'id_indicador'
        );
    }

    public function habilidades()
    {
        return $this->belongsToMany(
            Habilidad::class,
            'habilidad_objetivo_aprendizaje',
            'id_objetivo_aprendizaje',
            'id_habilidad'
        );
    }

    public function unidades()
    {
        return $this->belongsToMany(
            Unidad::class, 
            'unidad_objetivo_aprendizaje', 
            'id_objetivo_aprendizaje', 
            'id_unidad');
    }
}
