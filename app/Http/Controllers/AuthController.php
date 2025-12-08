<?php

namespace App\Http\Controllers;

use App\Models\Usuario;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /////////// REGISTRO ////////////
    public function register(Request $request){
        $request->validate([
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasenia' => 'required|string|min:6',
            'rol_id' => 'required|integer|exists:rols,id',
            'persona_id' => 'required|integer|exists:personas,id'
        ]);

        $usuario=Usuario::create([
            'correo'=>$request->correo,
            'contrasenia'=>Hash::make($request->contrasenia),
            'rol_id'=>$request->rol_id,
            'persona_id'=>$request->persona_id
        ]);

        $token = $usuario->createToken('auth-token')->plainTextToken;

        return response()->json([
            'access_token'=>$token,
            'token_type'=>'Bearer',
            'usuario'=>$usuario->load(['rol', 'persona']) ,
            'message' => 'Usuario registrado exitosamente'
        ], 201);
    }


    ////////////// LOG IN //////////////
    public function login(Request $request){
        $request->validate([
            'correo'=>'required',
            'contrasenia'=>'required|min:6'
        ]);

        $usuario=Usuario::where('correo', $request->correo)->first();
        
        if(!$usuario || !Hash::check($request->contrasenia, $usuario->contrasenia))
        //if (!$usuario || $request->contrasenia !== $usuario->contrasenia)
        {
            throw ValidationException::withMessages([
                'correo'=>['Los datos son incorrectos'],
            ]);
        }

        $token = $usuario->createToken('auth-token')->plainTextToken;

        return response()->json([
            'access_token'=>$token,
            'token_type'=>'Bearer',
            'usuario'=>$usuario->load(['rol', 'persona']),
        ]);

    }

    ////////////////////// LOG OUT ////////////////////////
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message'=>'Sesión cerrada con éxito'
        ]);
    }

    public function usuario(Request $request){
        return response()->json($request->user());
    }

}
