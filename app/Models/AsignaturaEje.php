<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignaturaEje extends Model
{
    use HasFactory;

    protected $table = 'asignatura_eje';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_asignatura',
        'id_eje',
    ];

    // Relaciones
    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class, 'id_asignatura');
    }

    public function eje()
    {
        return $this->belongsTo(Eje::class, 'id_eje');
    }
}
