<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EstadoAula;
use Illuminate\Http\Response;

class EstadoAulaController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $estadoAulas = EstadoAula::latest()->get();

        if ($estadoAulas->isEmpty()) {
            $data = [
                'message' => 'No se encontraron estados de aula',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $estadoAulas,
            'message' => 'Estados de aula obtenidos con éxito'
        ], 200);
    }

    public function show(EstadoAula $estadoAula)
    {
        if (!$estadoAula) {
            $data = [
                'message' => 'Estado de aula no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $estadoAula,
            'message' => 'Estado de aula obtenido con éxito'
        ], 200);
    }
}