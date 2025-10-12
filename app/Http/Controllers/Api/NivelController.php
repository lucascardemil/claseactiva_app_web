<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nivel;
use App\Models\NivelTipo;
use App\Models\NivelAsignatura;

class NivelController extends Controller
{
    protected $nivel;
    protected $nivelTipo;
    protected $nivelAsignatura;

    public function __construct(Nivel $nivel, NivelTipo $nivelTipo, NivelAsignatura $nivelAsignatura)
    {
        $this->nivel = $nivel;
        $this->nivelTipo = $nivelTipo;
        $this->nivelAsignatura = $nivelAsignatura;
    }

    // Listar todos
    public function index()
    {
        $niveles = Nivel::with(['tiposEnsenanza', 'asignaturas'])->get();
        return response()->json($niveles);
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);
        $nivel = $this->nivel->create($data);

        return response()->json([
            'status' => true,
            'nivel' => $nivel
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $nivel = $this->nivel->findOrFail($id);
        return response()->json($nivel);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $nivel = $this->nivel->findOrFail($id);
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'tiposEnsenanza' => 'sometimes|array',
            'asignaturas' => 'sometimes|array',
        ]);

        $nivel->update($data);

        if ($request->has('tiposEnsenanza')) {
            foreach ($request->tiposEnsenanza as $tipo) {
                $exists = $this->nivelTipo
                    ->where('id_nivel', $id)
                    ->where('id_tipo', $tipo['id'])
                    ->exists();

                if (!$exists && $tipo['check'] === true) {
                    $this->nivelTipo->create([
                        'id_nivel' => $id,
                        'id_tipo' => $tipo['id']
                    ]);
                } elseif ($exists && $tipo['check'] === false) {
                    $this->nivelTipo
                        ->where('id_nivel', $id)
                        ->where('id_tipo', $tipo['id'])
                        ->delete();
                }
            }
        }

        if ($request->has('asignaturas')) {
            foreach ($request->asignaturas as $asignatura) {
                $exists = $this->nivelAsignatura
                    ->where('id_nivel', $id)
                    ->where('id_asignatura', $asignatura['id'])
                    ->exists();

                if (!$exists && $asignatura['check'] === true) {
                    $this->nivelAsignatura->create([
                        'id_nivel' => $id,
                        'id_asignatura' => $asignatura['id'],
                    ]);
                } elseif ($exists && $asignatura['check'] === false) {
                    $this->nivelAsignatura
                        ->where('id_nivel', $id)
                        ->where('id_asignatura', $asignatura['id'])
                        ->delete();
                }
            }
        }

        return response()->json([
            'status' => true,
            'nivel' => $nivel
        ], 201);
    }

    // Eliminar
    public function destroy($id)
    {
        $niveles = Nivel::with(['tiposEnsenanza', 'asignaturas'])->where('id', $id)->first();
        if (!$niveles) {
            return response()->json(['message' => 'Nivel no encontrado'], 404);
        }

        foreach ($niveles->tiposEnsenanza as $tipo) {
            $this->nivelTipo
                ->where('id_nivel', $id)
                ->where('id_tipo', $tipo->id)
                ->delete();
        }

        foreach ($niveles->asignaturas as $asignatura) {
            $this->nivelAsignatura
                ->where('id_nivel', $id)
                ->where('id_asignatura', $asignatura->id)
                ->delete();
        }

        $nivel = $this->nivel->findOrFail($id);
        $nivel->delete();

        return response()->json([
            'status' => true,
            'nivel' => $nivel
        ], 201);
    }
}
