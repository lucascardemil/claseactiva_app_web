<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelTipo extends Model
{
    use HasFactory;

    // Nombre de la tabla (si no sigue la convención de plural en inglés)
    protected $table = 'nivel_tipo';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_nivel',
        'id_tipo',
    ];

    // Relaciones
    public function nivel()
    {
        return $this->belongsTo(Nivel::class, 'id_nivel');
    }

    public function tipoEnsenanza()
    {
        return $this->belongsTo(TipoEnsenanza::class, 'id_tipo');
    }
}
