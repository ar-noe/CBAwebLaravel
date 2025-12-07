<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModuloImpartido;
use Illuminate\Http\Response;

class ModuloImpartidoController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $modulosImpartidos = ModuloImpartido::latest()->get();

        if ($modulosImpartidos->isEmpty()) {
            $data = [
                'message' => 'No se encontraron módulos impartidos',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $modulosImpartidos->load(['modulo', 'aula', 'persona', 'horario', 'bimestre']),
            'message' => 'Módulos impartidos obtenidos con éxito'
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', ModuloImpartido::class);

        $validated = $request->validate([
            'modulo_id' => 'required|integer|exists:modulos,id',
            'aula_id' => 'required|integer|exists:aulas,id',
            'persona_id' => 'required|integer|exists:personas,id',
            'horario_id' => 'required|integer|exists:horarios,id',
            'bimestre_id' => 'required|integer|exists:bimestres,id'
        ]);

        $moduloImpartido = ModuloImpartido::create($validated);

        if (!$moduloImpartido) {
            $data = [
                'message' => 'Error al crear el módulo impartido',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'data' => $moduloImpartido->load(['modulo', 'aula', 'persona', 'horario', 'bimestre']),
            'status' => 201
        ];
        return response()->json($data, Response::HTTP_CREATED);
    }

    public function show(ModuloImpartido $moduloImpartido)
    {
        if (!$moduloImpartido) {
            $data = [
                'message' => 'Módulo impartido no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $moduloImpartido->load(['modulo', 'aula', 'persona', 'horario', 'bimestre']),
            'message' => 'Módulo impartido obtenido con éxito'
        ], 200);
    }

    public function update(Request $request, ModuloImpartido $moduloImpartido)
    {
        if (!$moduloImpartido) {
            $data = [
                'message' => 'Módulo impartido no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'modulo_id' => 'required|integer|exists:modulos,id',
            'aula_id' => 'required|integer|exists:aulas,id',
            'persona_id' => 'required|integer|exists:personas,id',
            'horario_id' => 'required|integer|exists:horarios,id',
            'bimestre_id' => 'required|integer|exists:bimestres,id'
        ]);

        $moduloImpartido->update($validated);

        return response()->json([
            'data' => $moduloImpartido->load(['modulo', 'aula', 'persona', 'horario', 'bimestre']),
            'message' => 'Módulo impartido actualizado con éxito'
        ], 200);
    }

    public function updatePartial(Request $request, ModuloImpartido $moduloImpartido)
    {
        if (!$moduloImpartido) {
            $data = [
                'message' => 'Módulo impartido no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'modulo_id' => 'integer|exists:modulos,id',
            'aula_id' => 'integer|exists:aulas,id',
            'persona_id' => 'integer|exists:personas,id',
            'horario_id' => 'integer|exists:horarios,id',
            'bimestre_id' => 'integer|exists:bimestres,id'
        ]);

        if ($request->has('modulo_id')) {
            $moduloImpartido->modulo_id = $request->modulo_id;
        }

        if ($request->has('aula_id')) {
            $moduloImpartido->aula_id = $request->aula_id;
        }

        if ($request->has('persona_id')) {
            $moduloImpartido->persona_id = $request->persona_id;
        }

        if ($request->has('horario_id')) {
            $moduloImpartido->horario_id = $request->horario_id;
        }

        if ($request->has('bimestre_id')) {
            $moduloImpartido->bimestre_id = $request->bimestre_id;
        }

        $moduloImpartido->save();

        $data = [
            'message' => 'Módulo impartido actualizado',
            'data' => $moduloImpartido->load(['modulo', 'aula', 'persona', 'horario', 'bimestre']),
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function destroy(ModuloImpartido $moduloImpartido)
    {
        $moduloImpartido->delete();
        
        $data = [
            'message' => 'Módulo impartido eliminado',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}