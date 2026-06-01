<?php

namespace App\Http\Controllers;

use App\Models\Camion;
use App\Models\CategoriaCamion;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\User;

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
    public function getCamionesByUserGroupedByCategoria($userId): JsonResponse
    {
        try {
            $user = User::find($userId);

            if (!$user) {
                return response()->json(['message' => 'Usuario no encontrado'], 404);
            }

            $camiones = Camion::with('categoria')
                ->where('users_id', $userId)
                ->get()
                ->groupBy(function ($camion) {
                    return $camion->categoria->categoria ?? 'Sin categoría';
                });

            // Estructura clara del resultado
            $resultado = [];
            foreach ($camiones as $categoria => $lista) {
                $resultado[] = [
                    'categoria' => $categoria,
                    'camiones' => $lista->map(function ($c) {
                        return [
                            'id' => $c->id,
                            'estado' => $c->estado,
                            'created_at' => $c->created_at,
                            'updated_at' => $c->updated_at,
                        ];
                    })->values()
                ];
            }

            return response()->json([
                'message' => 'Camiones agrupados por categoría',
                'data' => $resultado
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los camiones',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
