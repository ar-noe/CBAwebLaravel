<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;
use Illuminate\Http\Response;

class HorarioController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $horarios = Horario::latest()->get();

        if ($horarios->isEmpty()) {
            $data = [
                'message' => 'No se encontraron horarios',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $horarios,
            'message' => 'Horarios obtenidos con éxito'
        ], 200);
    }

    public function show(Horario $horario)
    {
        if (!$horario) {
            $data = [
                'message' => 'Horario no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $horario,
            'message' => 'Horario obtenido con éxito'
        ], 200);
    }
}