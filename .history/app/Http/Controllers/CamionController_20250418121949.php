<?php

namespace App\Http\Controllers;

use App\Models\Camion;
use App\Models\CategoriaCamion;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CamionController extends Controller
{
    /**
     * 📌 Obtener todas las categorías de camiones.
     */
    public function index(): JsonResponse
    {
        try {
            $categorias = CategoriaCamion::all();

            return response()->json([
                'message' => 'Lista de categorías de camiones',
                'data' => $categorias
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las categorías',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'categoria_id' => 'required|exists:categorias_camiones,id',
                'users_id' => 'required|exists:users,id',
                'estado' => 'nullable|string|max:45',
            ]);

            $camion = Camion::create([
                'users_id' =>  $request->input('users_id'),
                'categorias_camiones_id' => $request->input('categoria_id'),
                'estado' => $request->input('estado') ?? 'activo',
            ]);

            return response()->json([
                'message' => 'Camión registrado correctamente.',
                'camion' => $camion
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al registrar el camión.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
