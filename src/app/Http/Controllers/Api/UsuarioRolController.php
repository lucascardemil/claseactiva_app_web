<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioRolController extends Controller
{
    public function index() {
        return User::all();
    }

    public function show(User $user) {
        return $user->roles;
    }

    public function update(Request $request, User $user) {
        $request->validate([
            'roles' => 'required|array'
        ]);
        $user->syncRoles($request->roles);

        return response()->json([
            'status' => true,
            'message' => 'Roles actualizados'
        ], 201);
    }
}

