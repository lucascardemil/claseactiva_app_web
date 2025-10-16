<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignatura extends Model
{
    protected $table = 'asignaturas';

    protected $fillable = [
        'nombre',
    ];

    public function niveles()
    {
        return $this->belongsToMany(
            Nivel::class,
            'nivel_asignatura',
            'id_asignatura',
            'id_nivel'
        );
    }

    public function ejes()
    {
        return $this->belongsToMany(
            Eje::class,
            'asignatura_eje',
            'id_asignatura',   
            'id_eje'
        );
    }
}
