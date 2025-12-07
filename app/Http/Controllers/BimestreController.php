<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bimestre;

use Illuminate\Http\Response;

class BimestreController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $bimestres = Bimestre::latest()->get();

        if ($bimestres->isEmpty()) {
            $data = [
                'message' => 'No se encontraron bimestres',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json($bimestres, 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Bimestre::class);

        $validated = $request->validate([
            'nombre' => 'required|string|max:10',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio'
        ]);

        $bimestre = Bimestre::create([
            'nombre' => $request->nombre,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin
        ]);

        if (!$bimestre) {
            $data = [
                'message' => 'Error al crear el bimestre',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'bimestre' => $bimestre,
            'status' => 201
        ];
        return response()->json($data, 201);
    }

    public function show($id)
    {
        $bimestre = Bimestre::find($id);

        if (!$bimestre) {
            $data = [
                'message' => 'Bimestre no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $data = [
            'bimestre' => $bimestre,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function update(Request $request, Bimestre $bimestre)
    {
        if (!$bimestre) {
            $data = [
                'message' => 'Bimestre no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:10',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio'
        ]);

        $bimestre->nombre = $request->nombre;
        $bimestre->fecha_inicio = $request->fecha_inicio;
        $bimestre->fecha_fin = $request->fecha_fin;
        $bimestre->save();

        $data = [
            'message' => 'Bimestre actualizado',
            'bimestre' => $bimestre,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    public function updatePartial(Request $request, Bimestre $bimestre)
    {
        if (!$bimestre) {
            $data = [
                'message' => 'Bimestre no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'nombre' => 'string|max:10',
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date|after:fecha_inicio'
        ]);

        if ($request->has('nombre')) {
            $bimestre->nombre = $request->nombre;
        }

        if ($request->has('fecha_inicio')) {
            $bimestre->fecha_inicio = $request->fecha_inicio;
        }

        if ($request->has('fecha_fin')) {
            $bimestre->fecha_fin = $request->fecha_fin;
        }

        $bimestre->save();

        $data = [
            'message' => 'Bimestre actualizado',
            'bimestre' => $bimestre,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function destroy(Bimestre $bimestre)
    {
        $bimestre->delete();
        
        $data = [
            'message' => 'Bimestre eliminado',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}