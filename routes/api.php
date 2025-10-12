<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RolesController;
use App\Http\Controllers\Api\PermisoController;
use App\Http\Controllers\Api\RolPermisoController;
use App\Http\Controllers\Api\UsuarioRolController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UsuariosController;;

use App\Http\Controllers\Api\RecuperacionPassword;
use App\Http\Controllers\Api\TipoEnsenanzaController;
use App\Http\Controllers\Api\NivelController;
use App\Http\Controllers\Api\AsignaturaController;
use App\Http\Controllers\Api\EjeController;
use App\Http\Controllers\Api\ObjetivoAprendizajeController;
use App\Http\Controllers\Api\IndicadorController;
use App\Http\Controllers\Api\HabilidadController;
use App\Http\Controllers\Api\TipoHabilidadController;
use App\Http\Controllers\Api\UnidadController;
use App\Http\Controllers\Api\ImportarCsvController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/resetear-password', [RecuperacionPassword::class, 'enviarEmailRecuperacion']);
Route::get('/resetear-password/{token}/{email}', [RecuperacionPassword::class, 'mostrarFormularioRecuperacion'])->name('password.reset');
Route::get('/verificar-token/{token}/{email}', [RecuperacionPassword::class, 'verificarTokenRecuperacion']);
Route::post('/reset-password', [RecuperacionPassword::class, 'resetearPassword'])->name('password.update');

Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'user']);

Route::middleware(['auth:sanctum', 'permission:roles'])->group(function () {
    Route::get('/roles', [RolesController::class, 'index']);
    Route::post('/roles', [RolesController::class, 'store']);
    Route::delete('/roles/{id}', [RolesController::class, 'delete']);
    Route::put('/roles/{id}', [RolesController::class, 'update']);

    Route::get('/usuarios', [UsuarioRolController::class, 'index']);
    Route::get('/usuarios/{user}/roles', [UsuarioRolController::class, 'show']);
    Route::post('/usuarios/{user}/roles', [UsuarioRolController::class, 'update']);
});

Route::middleware(['auth:sanctum', 'permission:permisos'])->group(function () {

    Route::get('/permisos', [PermisoController::class, 'index']);
    Route::post('/permisos', [PermisoController::class, 'store']);
    Route::delete('/permisos/{id}', [PermisoController::class, 'delete']);

    Route::get('/permisos/{role}', [RolPermisoController::class, 'show']);
    Route::post('/permisos/{role}', [RolPermisoController::class, 'update']);
});

Route::middleware(['auth:sanctum', 'permission:usuarios'])->group(function () {

    Route::get('/usuarios', [UsuariosController::class, 'index']);
    Route::post('/usuarios', [UsuariosController::class, 'store']);
    Route::delete('/usuarios/{id}', [UsuariosController::class, 'delete']);
    Route::put('/usuarios/{id}', [UsuariosController::class, 'update']);
    Route::put('/usuarios/perfil/{id}', [UsuariosController::class, 'update_perfil']);
    Route::put('/usuarios/{id}/cambiar-password', [UsuariosController::class, 'cambiarPassword']);
});

Route::middleware(['auth:sanctum', 'permission:contenido-curricular'])->group(function () {

    Route::get('/tipos-ensenanza', [TipoEnsenanzaController::class, 'index']);
    Route::post('/tipos-ensenanza', [TipoEnsenanzaController::class, 'store']);
    Route::put('/tipos-ensenanza/{id}', [TipoEnsenanzaController::class, 'update']);
    Route::delete('/tipos-ensenanza/{id}', [TipoEnsenanzaController::class, 'destroy']);


    Route::get('/niveles', [NivelController::class, 'index']);
    Route::post('/niveles', [NivelController::class, 'store']);
    Route::put('/niveles/{id}', [NivelController::class, 'update']);
    Route::delete('/niveles/{id}', [NivelController::class, 'destroy']);


    Route::get('/asignaturas', [AsignaturaController::class, 'index']);
    Route::post('/asignaturas', [AsignaturaController::class, 'store']);
    Route::put('/asignaturas/{id}', [AsignaturaController::class, 'update']);
    Route::delete('/asignaturas/{id}', [AsignaturaController::class, 'destroy']);

    Route::get('/ejes', [EjeController::class, 'index']);
    Route::post('/ejes', [EjeController::class, 'store']);
    Route::put('/ejes/{id}', [EjeController::class, 'update']);
    Route::delete('/ejes/{id}', [EjeController::class, 'destroy']);

    Route::get('/objetivos-aprendizaje', [ObjetivoAprendizajeController::class, 'index']);
    Route::post('/objetivos-aprendizaje', [ObjetivoAprendizajeController::class, 'store']);
    Route::put('/objetivos-aprendizaje/{id}', [ObjetivoAprendizajeController::class, 'update']);
    Route::delete('/objetivos-aprendizaje/{id}', [ObjetivoAprendizajeController::class, 'destroy']);

    Route::get('/indicadores', [IndicadorController::class, 'index']);
    Route::post('/indicadores', [IndicadorController::class, 'store']);
    Route::get('/indicadores/{id}', [IndicadorController::class, 'show']);
    Route::put('/indicadores/{id}', [IndicadorController::class, 'update']);
    Route::delete('/indicadores/{id}', [IndicadorController::class, 'destroy']);

    Route::apiResource('habilidades', HabilidadController::class);
    Route::apiResource('tipos-habilidad', TipoHabilidadController::class);
    Route::apiResource('unidades', UnidadController::class);


    Route::post('/importar-csv', [ImportarCsvController::class, 'import']);

});
