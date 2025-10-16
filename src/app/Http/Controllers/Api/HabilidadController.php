<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Habilidad;
use App\Models\HabilidadTipoHabilidad;
use App\Models\HabilidadObjetivoAprendizaje;

class HabilidadController extends Controller
{
    protected $tipoHabilidad;
    protected $habilidad;
    protected $habilidadObjetivoAprendizaje;


    public function __construct(Habilidad $habilidad, HabilidadTipoHabilidad $tipoHabilidad, HabilidadObjetivoAprendizaje $habilidadObjetivoAprendizaje)
    {
        $this->habilidad = $habilidad;
        $this->tipoHabilidad = $tipoHabilidad;
        $this->habilidadObjetivoAprendizaje = $habilidadObjetivoAprendizaje;
    }

    // Listar todos
    public function index()
    {
        $habilidades = Habilidad::with('tiposHabilidades', 'objetivosAprendizaje')->get();
        return response()->json($habilidades);
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => 'required|string',
            'tipos_habilidades' => 'array',
        ]);

        $habilidad = $this->habilidad->create($data);


        if ($request->has('tipos_habilidades')) {
            foreach ($request->tipos_habilidades as $tipo_habilidad) {
                HabilidadTipoHabilidad::create([
                    'id_habilidad' => $habilidad->id,
                    'id_tipo_habilidad' => $tipo_habilidad,
                ]);
            }
        }


        return response()->json([
            'status' => true,
            'habilidad' => $habilidad
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $tipo = $this->tipoHabilidad->findOrFail($id);
        return response()->json($tipo);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $habilidad = $this->habilidad->findOrFail($id);
        $data = $request->validate([
            'descripcion' => 'sometimes|required|string',
            'tipos_habilidades' => 'array',
            'objetivos' => 'sometimes|array',
        ]);
        $habilidad->update($data);

        if ($request->has('tipos_habilidades')) {
            foreach ($request->tipos_habilidades as $tipo_habilidad) {
                $exists = $this->tipoHabilidad
                    ->where('id_habilidad', $id)
                    ->where('id_tipo_habilidad', $tipo_habilidad['id'])
                    ->exists();

                if (!$exists && $tipo_habilidad['check'] === true) {
                    $this->tipoHabilidad->create([
                        'id_habilidad' => $id,
                        'id_tipo_habilidad' => $tipo_habilidad['id']
                    ]);
                } elseif ($exists && $tipo_habilidad['check'] === false) {
                    $this->tipoHabilidad
                        ->where('id_habilidad', $id)
                        ->where('id_tipo_habilidad', $tipo_habilidad['id'])
                        ->delete();
                }
            }
        }

        if ($request->has('objetivos')) {
            foreach ($request->objetivos as $objetivo) {
                $exists = $this->habilidadObjetivoAprendizaje
                    ->where('id_habilidad', $id)
                    ->where('id_objetivo_aprendizaje', $objetivo['id'])
                    ->exists();

                if (!$exists && $objetivo['check'] === true) {
                    $this->habilidadObjetivoAprendizaje->create([
                        'id_habilidad' => $id,
                        'id_objetivo_aprendizaje' => $objetivo['id']
                    ]);
                } elseif ($exists && $objetivo['check'] === false) {
                    $this->habilidadObjetivoAprendizaje
                        ->where('id_habilidad', $id)
                        ->where('id_objetivo_aprendizaje', $objetivo['id'])
                        ->delete();
                }
            }
        }


        return response()->json([
            'status' => true,
            'habilidad' => $habilidad
        ], 201);
    }

    // Eliminar
    public function destroy($id)
    {
        $tipo = $this->tipoHabilidad->findOrFail($id);
        $tipo->delete();
        return response()->json([
            'status' => true,
            'habilidad' => $tipo
        ], 201);
    }
}
