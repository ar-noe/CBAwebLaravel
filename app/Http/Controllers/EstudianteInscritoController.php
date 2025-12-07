<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EstudianteInscrito;
use Illuminate\Http\Response;

class EstudianteInscritoController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $estudiantesInscritos = EstudianteInscrito::latest()->get();

        if ($estudiantesInscritos->isEmpty()) {
            $data = [
                'message' => 'No se encontraron estudiantes inscritos',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $estudiantesInscritos->load(['moduloImpartido', 'persona']),
            'message' => 'Estudiantes inscritos obtenidos con éxito'
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', EstudianteInscrito::class);

        $validated = $request->validate([
            'fecha_inscripcion' => 'required|date',
            'modulo_impartido_id' => 'required|integer|exists:modulos_impartidos,id',
            'persona_id' => 'required|integer|exists:personas,id'
        ]);

        $estudianteInscrito = EstudianteInscrito::create($validated);

        if (!$estudianteInscrito) {
            $data = [
                'message' => 'Error al inscribir al estudiante',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'data' => $estudianteInscrito->load(['moduloImpartido', 'persona']),
            'status' => 201
        ];
        return response()->json($data, Response::HTTP_CREATED);
    }

    public function show(EstudianteInscrito $estudianteInscrito)
    {
        if (!$estudianteInscrito) {
            $data = [
                'message' => 'Estudiante inscrito no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $estudianteInscrito->load(['moduloImpartido', 'persona']),
            'message' => 'Estudiante inscrito obtenido con éxito'
        ], 200);
    }

    public function update(Request $request, EstudianteInscrito $estudianteInscrito)
    {
        if (!$estudianteInscrito) {
            $data = [
                'message' => 'Estudiante inscrito no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'fecha_inscripcion' => 'required|date',
            'modulo_impartido_id' => 'required|integer|exists:modulos_impartidos,id',
            'persona_id' => 'required|integer|exists:personas,id'
        ]);

        $estudianteInscrito->update($validated);

        return response()->json([
            'data' => $estudianteInscrito->load(['moduloImpartido', 'persona']),
            'message' => 'Estudiante inscrito actualizado con éxito'
        ], 200);
    }

    public function updatePartial(Request $request, EstudianteInscrito $estudianteInscrito)
    {
        if (!$estudianteInscrito) {
            $data = [
                'message' => 'Estudiante inscrito no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'fecha_inscripcion' => 'date',
            'modulo_impartido_id' => 'integer|exists:modulos_impartidos,id',
            'persona_id' => 'integer|exists:personas,id'
        ]);

        if ($request->has('fecha_inscripcion')) {
            $estudianteInscrito->fecha_inscripcion = $request->fecha_inscripcion;
        }

        if ($request->has('modulo_impartido_id')) {
            $estudianteInscrito->modulo_impartido_id = $request->modulo_impartido_id;
        }

        if ($request->has('persona_id')) {
            $estudianteInscrito->persona_id = $request->persona_id;
        }

        $estudianteInscrito->save();

        $data = [
            'message' => 'Estudiante inscrito actualizado',
            'data' => $estudianteInscrito->load(['moduloImpartido', 'persona']),
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function destroy(EstudianteInscrito $estudianteInscrito)
    {
        $estudianteInscrito->delete();
        
        $data = [
            'message' => 'Estudiante inscrito eliminado',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}