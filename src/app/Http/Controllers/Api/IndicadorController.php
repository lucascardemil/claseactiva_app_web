<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Indicador;
use App\Models\IndicadorObjetivoAprendizaje;

class IndicadorController extends Controller
{
    protected $indicador;
    protected $indicadorObjetivoAprendizaje;

    public function __construct(Indicador $indicador, IndicadorObjetivoAprendizaje $indicadorObjetivoAprendizaje)
    {
        $this->indicador = $indicador;
        $this->indicadorObjetivoAprendizaje = $indicadorObjetivoAprendizaje;
    }

    // Listar todos
    public function index()
    {
        $indicadores = Indicador::with('objetivosAprendizaje')->get();
        return response()->json($indicadores);
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => 'nullable|string',
            // agrega otros campos según tu tabla indicadores
        ]);

        $indicador = $this->indicador->create($data);

        return response()->json([
            'status' => true,
            'indicador' => $indicador
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $indicador = $this->indicador->findOrFail($id);
        return response()->json($indicador, 200);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $indicador = $this->indicador->findOrFail($id);

        $data = $request->validate([
            'descripcion' => 'nullable|string',
            'objetivos' => 'sometimes|array',
        ]);

        $indicador->update($data);

        if ($request->has('objetivos')) {
            foreach ($request->objetivos as $objetivo) {
                $exists = $this->indicadorObjetivoAprendizaje
                    ->where('id_indicador', $id)
                    ->where('id_objetivo_aprendizaje', $objetivo['id'])
                    ->exists();

                if (!$exists && $objetivo['check'] === true) {
                    $this->indicadorObjetivoAprendizaje->create([
                        'id_indicador' => $id,
                        'id_objetivo_aprendizaje' => $objetivo['id']
                    ]);
                } elseif ($exists && $objetivo['check'] === false) {
                    $this->indicadorObjetivoAprendizaje
                        ->where('id_indicador', $id)
                        ->where('id_objetivo_aprendizaje', $objetivo['id'])
                        ->delete();
                }
            }
        }

        return response()->json([
            'status' => true,
            'indicador' => $indicador
        ], 200);
    }

    // Eliminar
    public function destroy($id)
    {
        $indicadores = Indicador::with(['objetivosAprendizaje'])->where('id', $id)->first();
        if (!$indicadores) {
            return response()->json(['message' => 'Indicador no encontrado'], 404);
        }

        foreach ($indicadores->objetivosAprendizaje as $objetivo) {
            $this->indicadorObjetivoAprendizaje
                ->where('id_indicador', $id)
                ->where('id_objetivo_aprendizaje', $objetivo->id)
                ->delete();
        }

        $indicador = $this->indicador->findOrFail($id);
        $indicador->delete();

        return response()->json([
            'status' => true,
            'message' => 'Indicador eliminado correctamente'
        ], 200);
    }
}
