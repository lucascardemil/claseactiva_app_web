<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoHabilidad;

class TipoHabilidadController extends Controller
{
    protected $tipoHabilidad;

    public function __construct(TipoHabilidad $tipoHabilidad)
    {
        $this->tipoHabilidad = $tipoHabilidad;
    }

    // Listar todos
    public function index()
    {
        return response()->json($this->tipoHabilidad->all());
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);
        $tipo = $this->tipoHabilidad->create($data);

        return response()->json([
            'status' => true,
            'tipoHabilidad' => $tipo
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
        $tipo = $this->tipoHabilidad->findOrFail($id);
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            // agrega otros campos según tu modelo
        ]);
        $tipo->update($data);
        return response()->json([
            'status' => true,
            'tipoHabilidad' => $tipo
        ], 201);
    }

    // Eliminar
    public function destroy($id)
    {
        $tipo = $this->tipoHabilidad->findOrFail($id);
        $tipo->delete();
        return response()->json([
            'status' => true,
            'tipoHabilidad' => $tipo
        ], 201);
    }
}
