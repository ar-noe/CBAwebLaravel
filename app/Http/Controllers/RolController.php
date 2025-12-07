<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Rol;

class RolController extends Controller
{
    
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }
    
    public function index()
    {
        $rols=Rol::latest()->get();
        
        if ($rols->isEmpty()) { //mensaje error
            $data = [
                'message' => 'No se encontraron roles',
                'status' => 404
            ];

            return response()->json($data, 404);
        }

        return response()->json([
            'data'=>$rols,
            'message'=>'Roles obtenidos con éxito'
        ], 200);
    }

    public function show(Rol $rol)
    {

        if (!$rol) {//mensaje de error
            $data = [
                'message' => 'Rol no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data'=>$rol,
            'message'=>'Roles obtenido con éxito'
        ]);
    }

}