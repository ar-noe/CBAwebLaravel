<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AulaController;
use App\Http\Controllers\BimestreController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EstadoAulaController;
use App\Http\Controllers\EstudianteInscritoController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\ModuloController;
use App\Http\Controllers\ModuloImpartidoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\UsuarioController;

use App\Http\Controllers\AuthController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/* ////////// AUTENTICACION ////////// */
Route::prefix('auth')->group(function(){
    //            ruta       nombre del controlador y  método en clase
    Route::middleware('auth:sanctum')->group(function(){
        Route::post('/register', [AuthController::class, 'register']);
    });
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum'); //sale de la sesión  y va autenticar
});

/* ////////// AULA ////////// */
Route::get('aulas', [AulaController::class, 'index']);
Route::get('aulas/{aula}', [AulaController::class, 'show']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('aulas', [AulaController::class, 'store']);
    Route::put('aulas/{aula}', [AulaController::class, 'update']);
    Route::patch('aulas/{aula}', [AulaController::class, 'updatePartial']);
    Route::delete('aulas/{aula}', [AulaController::class, 'destroy']);
});

/* ////////// BIMESTRE ////////// */
Route::get('bimestres', [BimestreController::class, 'index']);
Route::get('bimestres/{bimestre}', [BimestreController::class, 'show']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('bimestres', [BimestreController::class, 'store']);
    Route::put('bimestres/{bimestre}', [BimestreController::class, 'update']);
    Route::patch('bimestres/{bimestre}', [BimestreController::class, 'updatePartial']);
    Route::delete('bimestres/{bimestre}', [BimestreController::class, 'destroy']);
});

/* ////////// CURSO ////////// */
Route::get('cursos', [CursoController::class, 'index']);
Route::get('cursos/{curso}', [CursoController::class, 'show']);

/* ////////// ESTADO AULA ////////// */
Route::get('estados_aulas', [EstadoAulaController::class, 'index']);
Route::get('estados_aulas/{estado_aula}', [EstadoAulaController::class, 'show']);

/* ////////// ESTUDIANTE INSCRITO ////////// */
Route::get('estudiantes_inscritos', [EstudianteInscritoController::class, 'index']);
Route::get('estudiantes_inscritos/{estudiante_inscrito}', [EstudianteInscritoController::class, 'show']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('estudiantes_inscritos', [EstudianteInscritoController::class, 'store']);
    Route::put('estudiantes_inscritos/{estudiante_inscrito}', [EstudianteInscritoController::class, 'update']);
    Route::patch('estudiantes_inscritos/{estudiante_inscrito}', [EstudianteInscritoController::class, 'updatePartial']);
    Route::delete('estudiantes_inscritos/{estudiante_inscrito}', [EstudianteInscritoController::class, 'destroy']);
});

/* ////////// HORARIO ////////// */
Route::get('horarios', [HorarioController::class, 'index']);
Route::get('horarios/{horario}', [HorarioController::class, 'show']);

/* ////////// MODULO ////////// */
Route::get('modulos', [ModuloController::class, 'index']);
Route::get('modulos/{modulo}', [ModuloController::class, 'show']);


/* ////////// MODULO IMPARTIDO ////////// */
Route::get('modulos_impartidos', [ModuloImpartidoController::class, 'index']);
Route::get('modulos_impartidos/{modulo_impartido}', [ModuloImpartidoController::class, 'show']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('modulos_impartidos', [ModuloImpartidoController::class, 'store']);
    Route::put('modulos_impartidos/{modulo_impartido}', [ModuloImpartidoController::class, 'update']);
    Route::patch('modulos_impartidos/{modulo_impartido}', [ModuloImpartidoController::class, 'updatePartial']);
    Route::delete('modulos_impartidos/{modulo_impartido}', [ModuloImpartidoController::class, 'destroy']);
});

/* ////////// PERSONA ////////// */
Route::get('personas', [PersonaController::class, 'index']);
Route::get('personas/{persona}', [PersonaController::class, 'show']);
Route::post('personas', [PersonaController::class, 'store']);
Route::middleware('auth:sanctum')->group(function(){
    Route::put('personas/{persona}', [PersonaController::class, 'update']);
    Route::patch('personas/{persona}', [PersonaController::class, 'updatePartial']);
    Route::delete('personas/{persona}', [PersonaController::class, 'destroy']);
});

/* ////////// ROL ////////// */
Route::get('roles', [RolController::class, 'index']);
Route::get('roles/{rol}', [RolController::class, 'show']);

/* ////////// SUCURSAL ////////// */
Route::get('sucursales', [SucursalController::class, 'index']);
Route::get('sucursales/{sucursal}', [SucursalController::class, 'show']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('sucursales', [SucursalController::class, 'store']);
    Route::put('sucursales/{sucursal}', [SucursalController::class, 'update']);
    Route::patch('sucursales/{sucursal}', [SucursalController::class, 'updatePartial']);
    Route::delete('sucursales/{sucursal}', [SucursalController::class, 'destroy']);
});

/* ////////// USUARIO ////////// */
Route::get('usuarios', [UsuarioController::class, 'index']);
Route::get('usuarios/{usuario}', [UsuarioController::class, 'show']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('usuarios', [UsuarioController::class, 'store']);
    Route::put('usuarios/{usuario}', [UsuarioController::class, 'update']);
    Route::patch('usuarios/{usuario}', [UsuarioController::class, 'updatePartial']);
    Route::delete('usuarios/{usuario}', [UsuarioController::class, 'destroy']);
});