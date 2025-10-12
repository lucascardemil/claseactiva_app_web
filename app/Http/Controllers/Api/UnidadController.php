<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unidad;
use App\Models\UnidadObjetivoAprendizaje;

class UnidadController extends Controller
{
    protected $unidad;
    protected $unidadObjetivoAprendizaje;

    public function __construct(Unidad $unidad, UnidadObjetivoAprendizaje $unidadObjetivoAprendizaje)
    {
        $this->unidad = $unidad;
        $this->unidadObjetivoAprendizaje = $unidadObjetivoAprendizaje;
    }

    // Listar todos
    public function index()
    {
        $unidades = Unidad::with('objetivosAprendizaje')->get();
        return response()->json($unidades);
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $unidad = $this->unidad->create($data);

        return response()->json([
            'status' => true,
            'unidad' => $unidad
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $unidad = $this->unidad->findOrFail($id);
        return response()->json($unidad, 200);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $unidad = $this->unidad->findOrFail($id);

        $data = $request->validate([
            'nombre' => 'nullable|string',
            'objetivos' => 'sometimes|array',
        ]);

        $unidad->update($data);

        if ($request->has('objetivos')) {
            foreach ($request->objetivos as $objetivo) {
                $exists = $this->unidadObjetivoAprendizaje
                    ->where('id_unidad', $id)
                    ->where('id_objetivo_aprendizaje', $objetivo['id'])
                    ->exists();

                if (!$exists && $objetivo['check'] === true) {
                    $this->unidadObjetivoAprendizaje->create([
                        'id_unidad' => $id,
                        'id_objetivo_aprendizaje' => $objetivo['id']
                    ]);
                } elseif ($exists && $objetivo['check'] === false) {
                    $this->unidadObjetivoAprendizaje
                        ->where('id_unidad', $id)
                        ->where('id_objetivo_aprendizaje', $objetivo['id'])
                        ->delete();
                }
            }
        }

        return response()->json([
            'status' => true,
            'unidad' => $unidad
        ], 200);
    }

    // Eliminar
    public function destroy($id)
    {
        $unidades = Unidad::with(['objetivosAprendizaje'])->where('id', $id)->first();
        if (!$unidades) {
            return response()->json(['message' => 'Unidad no encontrado'], 404);
        }

        foreach ($unidades->objetivosAprendizaje as $objetivo) {
            $this->unidadObjetivoAprendizaje
                ->where('id_unidad', $id)
                ->where('id_objetivo_aprendizaje', $objetivo->id)
                ->delete();
        }

        $unidad = $this->unidad->findOrFail($id);
        $unidad->delete();

        return response()->json([
            'status' => true,
            'message' => 'Unidad eliminado correctamente'
        ], 200);
    }
}
