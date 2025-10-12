<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\CorreoRecuperacionPassword;
use App\Mail\CorreoCreacionUsuario;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class RecuperacionPassword extends Controller
{
    public function enviarEmailRecuperacion(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $token = app('auth.password.broker')->createToken($user);
        Mail::to($user->email)->send(new CorreoRecuperacionPassword($token, $user->email));

        return response()->json(['message' => 'Correo de recuperación enviado']);
    }

    public function enviarEmailCreacionUsuario($email, $plainPassword)
    {

        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        Mail::to($user->email)->send(new CorreoCreacionUsuario($user->email, $plainPassword));

        return response()->json(['message' => 'Correo de creación de usuario enviado']);
    }

    public function mostrarFormularioRecuperacion($token, $email)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json(['token' => $token, 'email' => $email]);
    }

    public function verificarTokenRecuperacion($token, $email)
    {
        $registro = DB::table('password_resets')
            ->where('email', $email)
            ->first();

        if (!$registro) {
            return response()->json(['message' => 'Token inválido.'], 400);
        }

        if (!Hash::check($token, $registro->token)) {
            return response()->json(['message' => 'Token inválido.'], 400);
        }

        if (Carbon::parse($registro->created_at)->addMinutes(60)->isPast()) {
            return response()->json(['message' => 'El token ha expirado.'], 410);
        }

        return response()->json(['valid' => true]);
    }



    public function resetearPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        $registro = DB::table('password_resets')
            ->where('email', $request->email)
            ->first();

        if (!$registro || !Hash::check($request->token, $registro->token)) {
            return response()->json(['message' => 'Token inválido.'], 400);
        }

        if (Carbon::parse($registro->created_at)->addMinutes(60)->isPast()) {
            return response()->json(['message' => 'El token ha expirado.'], 410);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json(['message' => 'Contraseña actualizada con éxito.']);
    }
}
