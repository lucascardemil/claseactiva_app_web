<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nivel extends Model
{
    protected $table = 'niveles';

    protected $fillable = [
        'nombre',
    ];

    public function tiposEnsenanza()
    {
        return $this->belongsToMany(TipoEnsenanza::class, 'nivel_tipo', 'id_nivel', 'id_tipo');
    }

    public function asignaturas()
    {
        return $this->belongsToMany(Asignatura::class, 'nivel_asignatura', 'id_nivel', 'id_asignatura');
    }
}
