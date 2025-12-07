<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;

class UsuarioController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $usuarios = Usuario::latest()->get();

        if ($usuarios->isEmpty()) {
            $data = [
                'message' => 'No se encontraron usuarios',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $usuarios->load(['rol', 'persona']),
            'message' => 'Usuarios obtenidos con éxito'
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Usuario::class);

        $validated = $request->validate([
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasenia' => 'required|string|min:6',
            'rol_id' => 'required|integer|exists:rols,id',
            'persona_id' => 'required|integer|exists:personas,id'
        ]);

        $usuario = Usuario::create([
            'correo' => $request->correo,
            'contrasenia' => Hash::make($request->contrasenia),
            'rol_id' => $request->rol_id,
            'persona_id' => $request->persona_id
        ]);

        if (!$usuario) {
            $data = [
                'message' => 'Error al crear el usuario',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'data' => $usuario->load(['rol', 'persona']),
            'status' => 201
        ];
        return response()->json($data, Response::HTTP_CREATED);
    }

    public function show(Usuario $usuario)
    {
        if (!$usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $usuario->load(['rol', 'persona']),
            'message' => 'Usuario obtenido con éxito'
        ], 200);
    }

    public function update(Request $request, Usuario $usuario)
    {
        if (!$usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'correo' => 'required|email|unique:usuarios,correo,' . $usuario->id,
            'contrasenia' => 'sometimes|string|min:6',
            'rol_id' => 'required|integer|exists:rols,id',
            'persona_id' => 'required|integer|exists:personas,id'
        ]);

        $updateData = [
            'correo' => $request->correo,
            'rol_id' => $request->rol_id,
            'persona_id' => $request->persona_id
        ];

        if ($request->has('contrasenia')) {
            $updateData['contrasenia'] = Hash::make($request->contrasenia);
        }

        $usuario->update($updateData);

        return response()->json([
            'data' => $usuario->load(['rol', 'persona']),
            'message' => 'Usuario actualizado con éxito'
        ], 200);
    }

    public function updatePartial(Request $request, Usuario $usuario)
    {
        if (!$usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'correo' => 'email|unique:usuarios,correo,' . $usuario->id,
            'contrasenia' => 'string|min:6',
            'rol_id' => 'integer|exists:rols,id',
            'persona_id' => 'integer|exists:personas,id'
        ]);

        if ($request->has('correo')) {
            $usuario->correo = $request->correo;
        }

        if ($request->has('contrasenia')) {
            $usuario->contrasenia = Hash::make($request->contrasenia);
        }

        if ($request->has('rol_id')) {
            $usuario->rol_id = $request->rol_id;
        }

        if ($request->has('persona_id')) {
            $usuario->persona_id = $request->persona_id;
        }

        $usuario->save();

        $data = [
            'message' => 'Usuario actualizado',
            'data' => $usuario->load(['rol', 'persona']),
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        
        $data = [
            'message' => 'Usuario eliminado',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}