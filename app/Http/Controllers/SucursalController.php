<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sucursal;
use Illuminate\Http\Response;

class SucursalController extends Controller
{
    public function __construct(){
        $this->middleware('auth:sanctum')->except('index', 'show');
    }

    public function index()
    {
        $sucursals = Sucursal::latest()->get();

        if ($sucursals->isEmpty()) {
            $data = [
                'message' => 'No se encontraron sucursales',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $sucursals,
            'message' => 'Sucursales obtenidas con éxito'
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Sucursal::class);

        $validated = $request->validate([
            'alias' => 'required|string|max:30',
            'ubicacion' => 'required|string',
            'telefono_contacto' => 'required|string|max:15'
        ]);

        $sucursal = Sucursal::create($validated);

        if (!$sucursal) {
            $data = [
                'message' => 'Error al crear la sucursal',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'data' => $sucursal,
            'status' => 201
        ];
        return response()->json($data, Response::HTTP_CREATED);
    }

    public function show(Sucursal $sucursal)
    {
        if (!$sucursal) {
            $data = [
                'message' => 'Sucursal no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json([
            'data' => $sucursal,
            'message' => 'Sucursal obtenida con éxito'
        ], 200);
    }

    public function update(Request $request, Sucursal $sucursal)
    {
        if (!$sucursal) {
            $data = [
                'message' => 'Sucursal no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'alias' => 'required|string|max:30',
            'ubicacion' => 'required|string',
            'telefono_contacto' => 'required|string|max:15'
        ]);

        $sucursal->update($validated);

        return response()->json([
            'data' => $sucursal,
            'message' => 'Sucursal actualizada con éxito'
        ], 200);
    }

    public function updatePartial(Request $request, Sucursal $sucursal)
    {
        if (!$sucursal) {
            $data = [
                'message' => 'Sucursal no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validated = $request->validate([
            'alias' => 'string|max:30',
            'ubicacion' => 'string',
            'telefono_contacto' => 'string|max:15'
        ]);

        if ($request->has('alias')) {
            $sucursal->alias = $request->alias;
        }

        if ($request->has('ubicacion')) {
            $sucursal->ubicacion = $request->ubicacion;
        }

        if ($request->has('telefono_contacto')) {
            $sucursal->telefono_contacto = $request->telefono_contacto;
        }

        $sucursal->save();

        $data = [
            'message' => 'Sucursal actualizada',
            'data' => $sucursal,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function destroy(Sucursal $sucursal)
    {
        $sucursal->delete();
        
        $data = [
            'message' => 'Sucursal eliminada',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}