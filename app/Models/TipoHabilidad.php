<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoHabilidad extends Model
{
    protected $table = 'tipos_habilidad';

    protected $fillable = [
        'nombre',
    ];

    public function habilidades()
    {
        return $this->hasMany(Habilidad::class, 'id_tipo_habilidad');
    }
}