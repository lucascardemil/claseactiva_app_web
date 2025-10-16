<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Eje;
use App\Models\EjeObjetivoAprendizaje;

class EjeController extends Controller
{
    protected $eje;
    protected $ejeObjetivoAprendizaje;

    public function __construct(Eje $eje, EjeObjetivoAprendizaje $ejeObjetivoAprendizaje)
    {
        $this->eje = $eje;
        $this->ejeObjetivoAprendizaje = $ejeObjetivoAprendizaje;
    }

    // Listar todos
    public function index()
    {
        $ejes = Eje::with('asignaturas.niveles', 'objetivosAprendizaje')->get();
        return response()->json($ejes);
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            // agrega otros campos según tu modelo Eje
        ]);
        $eje = $this->eje->create($data);

        return response()->json([
            'status' => true,
            'eje' => $eje
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $eje = $this->eje->findOrFail($id);
        return response()->json($eje);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $eje = $this->eje->findOrFail($id);
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'objetivos' => 'sometimes|array',
        ]);

        $eje->update($data);

        if ($request->has('objetivos')) {
            foreach ($request->objetivos as $objetivo) {
                $exists = $this->ejeObjetivoAprendizaje
                    ->where('id_eje', $id)
                    ->where('id_objetivo_aprendizaje', $objetivo['id'])
                    ->exists();

                if (!$exists && $objetivo['check'] === true) {
                    $this->ejeObjetivoAprendizaje->create([
                        'id_eje' => $id,
                        'id_objetivo_aprendizaje' => $objetivo['id']
                    ]);
                } elseif ($exists && $objetivo['check'] === false) {
                    $this->ejeObjetivoAprendizaje
                        ->where('id_eje', $id)
                        ->where('id_objetivo_aprendizaje', $objetivo['id'])
                        ->delete();
                }
            }
        }

        

        return response()->json([
            'status' => true,
            'eje' => $eje
        ], 201);
    }

    // Eliminar
    public function destroy($id)
    {
        $eje = $this->eje->findOrFail($id);
        $eje->delete();
        return response()->json([
            'status' => true,
            'eje' => $eje
        ], 201);
    }
}
