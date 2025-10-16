<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asignatura;
use App\Models\AsignaturaEje;
use App\Models\NivelAsignatura;
use Illuminate\Support\Facades\DB;

class AsignaturaController extends Controller
{
    protected $asignatura;
    protected $asignaturaEje;
    protected $nivelAsignatura;

    public function __construct(Asignatura $asignatura, AsignaturaEje $asignaturaEje, NivelAsignatura $nivelAsignatura)
    {
        $this->asignatura = $asignatura;
        $this->asignaturaEje = $asignaturaEje;
        $this->nivelAsignatura = $nivelAsignatura;
    }

    // Listar todos
    public function index()
    {
        $asignaturas = Asignatura::with(['ejes', 'niveles'])->get();
        return response()->json($asignaturas);
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            // agrega otros campos según tu modelo Asignatura
        ]);
        $asignatura = $this->asignatura->create($data);

        return response()->json([
            'status' => true,
            'asignatura' => $asignatura
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $asignatura = $this->asignatura->findOrFail($id);
        return response()->json($asignatura);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $asignatura = $this->asignatura->findOrFail($id);
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'ejes' => 'sometimes|array',
            'niveles' => 'sometimes|array',
        ]);

        $asignatura->update($data);

        if ($request->has('niveles')) {
            foreach ($request->niveles as $nivel) {
                $exists = $this->nivelAsignatura
                    ->where('id_asignatura', $id)
                    ->where('id_nivel', $nivel['id'])
                    ->exists();

                if (!$exists && $nivel['check'] === true) {
                    $this->nivelAsignatura->create([
                        'id_asignatura' => $id,
                        'id_nivel' => $nivel['id'],
                    ]);
                } elseif ($exists && $nivel['check'] === false) {
                    $this->nivelAsignatura
                        ->where('id_asignatura', $id)
                        ->where('id_nivel', $nivel['id'])
                        ->delete();
                }
            }
        }

        if ($request->has('ejes')) {
            foreach ($request->ejes as $eje) {
                $exists = $this->asignaturaEje
                    ->where('id_asignatura', $id)
                    ->where('id_eje', $eje['id'])
                    ->exists();

                if (!$exists && $eje['check'] === true) {
                    $this->asignaturaEje->create([
                        'id_asignatura' => $id,
                        'id_eje' => $eje['id'],
                    ]);
                } elseif ($exists && $eje['check'] === false) {
                    $this->asignaturaEje
                        ->where('id_asignatura', $id)
                        ->where('id_eje', $eje['id'])
                        ->delete();
                }
            }
        }


        return response()->json([
            'status' => true,
            'asignatura' => $asignatura
        ], 201);
    }

    // Eliminar
    public function destroy($id)
    {
        $asignaturas = Asignatura::with(['ejes', 'niveles'])->where('id', $id)->first();
        if (!$asignaturas) {
            return response()->json(['message' => 'Asignatura no encontrado'], 404);
        }

        foreach ($asignaturas->niveles as $nivel) {
            $this->nivelAsignatura
                ->where('id_asignatura', $id)
                ->where('id_nivel', $nivel->id)
                ->delete();
        }

        foreach ($asignaturas->ejes as $eje) {
            $this->asignaturaEje
                ->where('id_asignatura', $id)
                ->where('id_eje', $eje->id)
                ->delete();
        }

        $asignatura = $this->asignatura->findOrFail($id);
        $asignatura->delete();

        return response()->json([
            'status' => true,
            'asignatura' => $asignatura
        ], 201);
    }
}
