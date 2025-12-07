<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aula;

use Illuminate\Http\Response;
 
class AulaController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $aulas = Aula::latest()->get();

        if ($aulas->isEmpty()) {
            $data = [
                'message' => 'No se encontraron aulas',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data'=>$aulas->load(['sucursal', 'estadoAula']),
            'message'=>'Aulas obtenidas con éxito'
        ], 200);
    }

    
    public function store(Request $request)
    {
        $this->authorize('create', Aula::class);

        $validated = $request->validate([
            'numero_aula' => 'required|string|max:10',
            'capacidad' => 'required|integer|min:1|max:255',
            'sucursal_id' => 'required|integer|exists:sucursals,id',
            'estado_aula_id' => 'required|integer|exists:estado_aulas,id'    
        ]);

       $aula = Aula::create($validated);

        if (!$aula) {
            $data = [
                'message' => 'Error al crear el aula',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'aula' => $aula->load(['sucursal', 'estadoAula']),
            'status' => 201
        ];
        return response()->json($data, Response::HTTP_CREATED);
    }


    
    public function show(Aula $aula)
    {

        if (!$aula) {
            $data = [
                'message' => 'Aula no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data'=>$aula->load(['sucursal', 'estadoAula']),
            'message'=>'Aula obtenida con éxito'
        ]);
    }

    
    
    public function update(Request $request, Aula $aula)
    {
        $this->authorize('update', $aula);

        if (!$aula) {
            $data = [
                'message' => 'Aula no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'numero_aula' => 'required|string|max:10',
            'capacidad' => 'required|integer|min:1|max:255',
            'sucursal_id' => 'required|integer|exists:sucursals,id',
            'estado_aula_id' => 'required|integer|exists:estado_aulas,id'    
        ]);

        $aula->update($validated);

        return response()->json([
            'data'=>$aula->load(['sucursal', 'estadoAula']),
            'message'=>'Aula actualizada con éxito'
        ]);
    }

    
     public function updatePartial(Request $request, Aula $aula)
    {
        $this->authorize('updatePartial', $aula);

        if (!$aula) {
            $data = [
                'message' => 'Aula no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'numero_aula' => 'string|max:10',
            'capacidad' => 'integer|min:1|max:255',
            'sucursal_id' => 'integer|exists:sucursals,id',
            'estado_aula_id' => 'integer|exists:estado_aulas,id'    
        ]);

        if ($request->has('numero_aula')) {
            $aula->numero_aula = $request->numero_aula;
        }

        if ($request->has('capacidad')) {
            $aula->capacidad = $request->capacidad;
        }

        if ($request->has('sucursal_id')) {
            $aula->sucursal_id = $request->sucursal_id;
        }

        if ($request->has('estado_aula_id')) {
            $aula->estado_aula_id = $request->estado_aula_id;
        }

        $aula->save();

        $data = [
            'message' => 'Aula actualizada',
            'aula' => $aula->load(['sucursal', 'estadoAula']),
            'status' => 200
        ];
        return response()->json($data, 200);
    }
    

    public function destroy(Aula $aula)
    {
        $this->authorize('delete', $aula);

        $aula->delete();
        
        $data = [
            'message' => 'Aula eliminada',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}
