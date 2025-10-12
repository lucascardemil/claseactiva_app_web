<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEnsenanza extends Model
{
    protected $table = 'tipos_ensenanza';

    protected $fillable = [
        'nombre',
    ];

    public function niveles()
    {
        return $this->belongsToMany(Nivel::class, 'nivel_tipo', 'id_tipo', 'id_nivel');
    }
}