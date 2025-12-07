<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;

use Illuminate\Http\Response;

class CursoController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $cursos = Curso::latest()->get();

        if ($cursos->isEmpty()) {
            $data = [
                'message' => 'No se encontraron cursos',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $cursos,
            'message' => 'Cursos obtenidos con éxito'
        ], 200);
    }

    public function show(Curso $curso)
    {
        if (!$curso) {
            $data = [
                'message' => 'Curso no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $curso,
            'message' => 'Curso obtenido con éxito'
        ], 200);
    }
}