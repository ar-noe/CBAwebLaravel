<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Modulo;
use Illuminate\Http\Response;

class ModuloController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $modulos = Modulo::latest()->get();

        if ($modulos->isEmpty()) {
            $data = [
                'message' => 'No se encontraron módulos',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $modulos->load(['curso']),
            'message' => 'Módulos obtenidos con éxito'
        ], 200);
    }

    public function show(Modulo $modulo)
    {
        if (!$modulo) {
            $data = [
                'message' => 'Módulo no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $modulo->load(['curso']),
            'message' => 'Módulo obtenido con éxito'
        ], 200);
    }
}