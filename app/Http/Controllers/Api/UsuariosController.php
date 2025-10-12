<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Api\RecuperacionPassword;

class UsuariosController extends Controller
{
    protected $recuperacionPassword;

    public function __construct(RecuperacionPassword $recuperacionPassword)
    {
        $this->recuperacionPassword = $recuperacionPassword;
    }

    public function index()
    {
        return User::with(['roles.permissions'])
            // ->whereDoesntHave('roles', function ($query) {
            //     $query->where('name', 'Administrador');
            // })
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rut' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
        ]);

        // Generar una contraseña aleatoria sin encriptar
        $plainPassword = \Illuminate\Support\Str::random(10);

        $user = User::create([
            'name' => $request->name,
            'rut' => $request->rut,
            'email' => $request->email,
            'password' => bcrypt($plainPassword), // Guardar sin bcrypt
        ]);

        if ($user) {
            // Usar la función de RecuperacionPassword solo si el usuario fue creado
            $this->recuperacionPassword->enviarEmailCreacionUsuario($user->email, $plainPassword);
        }

        return response()->json([
            'status' => true,
            'usuario' => $user
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rut' => 'required|string|max:255|unique:users,rut,' . $id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->rut = $request->rut;
        $user->email = $request->email;
        $user->save();

        return response()->json([
            'status' => true,
            'usuario' => $user
        ], 201);
    }

    public function update_perfil(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return response()->json([
            'status' => true,
            'usuario' => $user
        ], 201);
    }


    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'Usuario eliminado correctamente'
        ], 201);
    }

    public function cambiarPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:6'
        ]);

        $usuario = User::findOrFail($id);
        $usuario->password = bcrypt($request->password);
        $usuario->save();

        return response()->json([
            'status' => true,
            'message' => 'Contraseña actualizada'
        ], 201);
    }
}
