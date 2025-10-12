<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ObjetivoAprendizaje;
use App\Models\EjeObjetivoAprendizaje;
use App\Models\IndicadorObjetivoAprendizaje;
use App\Models\HabilidadObjetivoAprendizaje;
use App\Models\UnidadObjetivoAprendizaje;

class ObjetivoAprendizajeController extends Controller
{
    protected $objetivo_aprendizaje;
    protected $ejeObjetivoAprendizaje;
    protected $indicadorObjetivoAprendizaje;
    protected $habilidadObjetivoAprendizaje;
    protected $unidadObjetivoAprendizaje;

    public function __construct(
        ObjetivoAprendizaje $objetivo_aprendizaje, 
        EjeObjetivoAprendizaje $ejeObjetivoAprendizaje, 
        IndicadorObjetivoAprendizaje $indicadorObjetivoAprendizaje, 
        HabilidadObjetivoAprendizaje $habilidadObjetivoAprendizaje,
        UnidadObjetivoAprendizaje $unidadObjetivoAprendizaje
    )
    {
        $this->objetivo_aprendizaje = $objetivo_aprendizaje;
        $this->ejeObjetivoAprendizaje = $ejeObjetivoAprendizaje;
        $this->indicadorObjetivoAprendizaje = $indicadorObjetivoAprendizaje;
        $this->habilidadObjetivoAprendizaje = $habilidadObjetivoAprendizaje;
        $this->unidadObjetivoAprendizaje = $unidadObjetivoAprendizaje;
    }

    // Listar todos
    public function index()
    {
        $objetivos_aprendizaje = ObjetivoAprendizaje::with(['ejes.asignaturas.niveles', 'indicadores', 'habilidades', 'unidades'])->get();
        return response()->json($objetivos_aprendizaje);
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => 'required|string',
        ]);
        $objetivo_aprendizaje = $this->objetivo_aprendizaje->create($data);

        return response()->json([
            'status' => true,
            'objetivo_aprendizaje' => $objetivo_aprendizaje
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $objetivo_aprendizaje = $this->objetivo_aprendizaje->findOrFail($id);
        return response()->json($objetivo_aprendizaje);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $objetivo_aprendizaje = $this->objetivo_aprendizaje->findOrFail($id);
        $data = $request->validate([
            'descripcion' => 'sometimes|required|string',
            'objetivos' => 'sometimes|array',
            'indicadores' => 'sometimes|array',
            'habilidades' => 'sometimes|array',
            'unidades' => 'sometimes|array',
        ]);

        $objetivo_aprendizaje->update($data);

        if ($request->has('objetivos')) {
            foreach ($request->objetivos as $objetivo) {
                $exists = $this->ejeObjetivoAprendizaje
                    ->where('id_objetivo_aprendizaje', $id)
                    ->where('id_eje', $objetivo['id'])
                    ->exists();

                if (!$exists && $objetivo['check'] === true) {
                    $this->ejeObjetivoAprendizaje->create([
                        'id_objetivo_aprendizaje' => $id,
                        'id_eje' => $objetivo['id']
                    ]);
                } elseif ($exists && $objetivo['check'] === false) {
                    $this->ejeObjetivoAprendizaje
                        ->where('id_objetivo_aprendizaje', $id)
                        ->where('id_eje', $objetivo['id'])
                        ->delete();
                }
            }
        }

        if ($request->has('indicadores')) {
            foreach ($request->indicadores as $indicador) {
                $exists = $this->indicadorObjetivoAprendizaje
                    ->where('id_objetivo_aprendizaje', $id)
                    ->where('id_indicador', $indicador['id'])
                    ->exists();

                if (!$exists && $indicador['check'] === true) {
                    $this->indicadorObjetivoAprendizaje->create([
                        'id_objetivo_aprendizaje' => $id,
                        'id_indicador' => $indicador['id']
                    ]);
                } elseif ($exists && $indicador['check'] === false) {
                    $this->indicadorObjetivoAprendizaje
                        ->where('id_objetivo_aprendizaje', $id)
                        ->where('id_indicador', $indicador['id'])
                        ->delete();
                }
            }
        }

        if ($request->has('habilidades')) {
            foreach ($request->habilidades as $habilidad) {
                $exists = $this->habilidadObjetivoAprendizaje
                    ->where('id_objetivo_aprendizaje', $id)
                    ->where('id_habilidad', $habilidad['id'])
                    ->exists();

                if (!$exists && $habilidad['check'] === true) {
                    $this->habilidadObjetivoAprendizaje->create([
                        'id_objetivo_aprendizaje' => $id,
                        'id_habilidad' => $habilidad['id']
                    ]);
                } elseif ($exists && $habilidad['check'] === false) {
                    $this->habilidadObjetivoAprendizaje
                        ->where('id_objetivo_aprendizaje', $id)
                        ->where('id_habilidad', $habilidad['id'])
                        ->delete();
                }
            }
        }

        if ($request->has('unidades')) {
            foreach ($request->unidades as $unidad) {
                $exists = $this->unidadObjetivoAprendizaje
                    ->where('id_objetivo_aprendizaje', $id)
                    ->where('id_unidad', $unidad['id'])
                    ->exists();

                if (!$exists && $unidad['check'] === true) {
                    $this->unidadObjetivoAprendizaje->create([
                        'id_objetivo_aprendizaje' => $id,
                        'id_unidad' => $unidad['id']
                    ]);
                } elseif ($exists && $unidad['check'] === false) {
                    $this->unidadObjetivoAprendizaje
                        ->where('id_objetivo_aprendizaje', $id)
                        ->where('id_unidad', $unidad['id'])
                        ->delete();
                }
            }
        }




        return response()->json([
            'status' => true,
            'objetivo_aprendizaje' => $objetivo_aprendizaje
        ], 201);
    }

    // Eliminar
    public function destroy($id)
    {
        $objetivos_aprendizaje = ObjetivoAprendizaje::with(['ejes'])->where('id', $id)->first();
        if (!$objetivos_aprendizaje) {
            return response()->json(['message' => 'ObjetivoAprendizaje no encontrado'], 404);
        }

        foreach ($objetivos_aprendizaje->ejes as $eje) {
            $this->ejeObjetivoAprendizaje
                ->where('id_objetivo_aprendizaje', $id)
                ->where('id_eje', $eje->id)
                ->delete();
        }

        $objetivo_aprendizaje = $this->objetivo_aprendizaje->findOrFail($id);
        $objetivo_aprendizaje->delete();

        return response()->json([
            'status' => true,
            'objetivo_aprendizaje' => $objetivo_aprendizaje
        ], 201);
    }
}
