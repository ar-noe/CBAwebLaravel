<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Persona;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('login');
    }
    
    /////////// REGISTRO COMPLETO (Persona + Usuario con credenciales automáticas) ////////////
    public function register(Request $request)
    {
        $this->authorize('create', Usuario::class);

        // Validar datos de persona y rol
        $request->validate([
            'ci' => 'required|string|max:10|unique:personas,ci',
            'nombres' => 'required|string|max:70',
            'ap_pat' => 'required|string|max:50',
            'ap_mat' => 'required|string|max:50',
            'fecha_nac' => 'required|date',
            'rol_id' => 'required|integer|exists:rols,id'
        ]);
        
        try {
            DB::beginTransaction();
            
            // 1. Crear la persona
            $persona = Persona::create([
                'ci' => $request->ci,
                'nombres' => $request->nombres,
                'ap_pat' => $request->ap_pat,
                'ap_mat' => $request->ap_mat,
                'fecha_nac' => $request->fecha_nac,
            ]);
            
            // 2. Generar credenciales automáticas
            $credenciales = $this->generarCredencialesAutomaticas($persona);
            
            
            // 4. Crear el usuario con credenciales automáticas
            $usuario = Usuario::create([
                'correo' => $credenciales['correo'],
                'contrasenia' => Hash::make($credenciales['contrasenia']),
                'rol_id' => $request->rol_id,
                'persona_id' => $persona->id,
            ]);
            
            $token = $usuario->createToken('auth-token')->plainTextToken;
            
            DB::commit();
            
            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'usuario' => $usuario->load(['rol', 'persona']),
                'credenciales_generadas' => [
                    'correo' => $credenciales['correo'],
                    'contrasenia' => $credenciales['contrasenia'],
                    'mensaje' => 'Guarde estas credenciales para iniciar sesión'
                ],
                'message' => 'Registro exitoso. Persona y usuario creados con credenciales automáticas.'
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error en el registro',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Genera credenciales automáticas basadas en CI y fecha de nacimiento
     */
    private function generarCredencialesAutomaticas(Persona $persona): array
    {
        // Limpiar CI (solo números)
        $ciLimpio = preg_replace('/[^0-9]/', '', $persona->ci);
        
        // Extraer partes de la fecha
        $fecha = strtotime($persona->fecha_nac);
        $anio = date('Y', $fecha);
        $mes = date('m', $fecha);
        $dia = date('d', $fecha);
        
        // Formato de correo: cba + ci 
        $correoBase = 'cba'.$ciLimpio;
        
        // Contraseña: CI + año de nacimiento
        $contrasenia = 'cb@'.$anio.$mes.$dia;
        
        return [
            'correo' => $correoBase,
            'contrasenia' => $contrasenia,
        ];
    }
    
    ////////////// LOG IN //////////////
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required',
            'contrasenia' => 'required|min:6'
        ]);
        
        $usuario = Usuario::where('correo', $request->correo)->first();
        
        if (!$usuario || !Hash::check($request->contrasenia, $usuario->contrasenia)) {
            throw ValidationException::withMessages([
                'correo' => ['Las credenciales son incorrectas'],
            ]);
        }
        
        $token = $usuario->createToken('auth-token')->plainTextToken;
        
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'usuario' => $usuario->load(['rol', 'persona']),
            'message' => 'Inicio de sesión exitoso'
        ]);
    }
    
    ////////////////////// LOG OUT ////////////////////////
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Sesión cerrada con éxito'
        ]);
    }
    
    public function usuario(Request $request)
    {
        return response()->json($request->user());
    }
}