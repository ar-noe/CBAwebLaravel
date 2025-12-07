<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use Illuminate\Http\Response;

class PersonaController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show', 'store');//porque se debe de poder crear una persona
    }

    public function index()
    {
        $personas = Persona::latest()->get();

        if ($personas->isEmpty()) {
            $data = [
                'message' => 'No se encontraron personas',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $personas,
            'message' => 'Personas obtenidas con éxito'
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Persona::class);

        $validated = $request->validate([
            'ci' => 'required|string|max:10|unique:personas,ci',
            'nombres' => 'required|string|max:70',
            'ap_pat' => 'required|string|max:50',
            'ap_mat' => 'required|string|max:50',
            'fecha_nac' => 'required|date'
        ]);

        $persona = Persona::create($validated);

        if (!$persona) {
            $data = [
                'message' => 'Error al crear la persona',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'data' => $persona,
            'status' => 201
        ];
        return response()->json($data, Response::HTTP_CREATED);
    }

    public function show(Persona $persona)
    {
        if (!$persona) {
            $data = [
                'message' => 'Persona no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $persona,
            'message' => 'Persona obtenida con éxito'
        ], 200);
    }

    public function update(Request $request, Persona $persona)
    {
        if (!$persona) {
            $data = [
                'message' => 'Persona no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'ci' => 'required|string|max:10|unique:personas,ci,' . $persona->id,
            'nombres' => 'required|string|max:70',
            'ap_pat' => 'required|string|max:50',
            'ap_mat' => 'required|string|max:50',
            'fecha_nac' => 'required|date'
        ]);

        $persona->update($validated);

        return response()->json([
            'data' => $persona,
            'message' => 'Persona actualizada con éxito'
        ], 200);
    }

    public function updatePartial(Request $request, Persona $persona)
    {
        if (!$persona) {
            $data = [
                'message' => 'Persona no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'ci' => 'string|max:10|unique:personas,ci,' . $persona->id,
            'nombres' => 'string|max:70',
            'ap_pat' => 'string|max:50',
            'ap_mat' => 'string|max:50',
            'fecha_nac' => 'date'
        ]);

        if ($request->has('ci')) {
            $persona->ci = $request->ci;
        }

        if ($request->has('nombres')) {
            $persona->nombres = $request->nombres;
        }

        if ($request->has('ap_pat')) {
            $persona->ap_pat = $request->ap_pat;
        }

        if ($request->has('ap_mat')) {
            $persona->ap_mat = $request->ap_mat;
        }

        if ($request->has('fecha_nac')) {
            $persona->fecha_nac = $request->fecha_nac;
        }

        $persona->save();

        $data = [
            'message' => 'Persona actualizada',
            'data' => $persona,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();
        
        $data = [
            'message' => 'Persona eliminada',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}