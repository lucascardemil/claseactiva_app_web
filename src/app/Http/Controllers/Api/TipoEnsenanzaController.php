<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoEnsenanza;

class TipoEnsenanzaController extends Controller
{
    protected $tipoEnsenanza;

    public function __construct(TipoEnsenanza $tipoEnsenanza)
    {
        $this->tipoEnsenanza = $tipoEnsenanza;
    }

    // Listar todos
    public function index()
    {
        return response()->json($this->tipoEnsenanza->all());
    }

    // Crear nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);
        $tipo = $this->tipoEnsenanza->create($data);

        return response()->json([
            'status' => true,
            'tipoEnsenanza' => $tipo
        ], 201);
    }

    // Mostrar uno
    public function show($id)
    {
        $tipo = $this->tipoEnsenanza->findOrFail($id);
        return response()->json($tipo);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $tipo = $this->tipoEnsenanza->findOrFail($id);
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            // agrega otros campos según tu modelo
        ]);
        $tipo->update($data);
        return response()->json([
            'status' => true,
            'tipoEnsenanza' => $tipo
        ], 201);
    }

    // Eliminar
    public function destroy($id)
    {
        $tipo = $this->tipoEnsenanza->findOrFail($id);
        $tipo->delete();
        return response()->json([
            'status' => true,
            'tipoEnsenanza' => $tipo
        ], 201);
    }
}
