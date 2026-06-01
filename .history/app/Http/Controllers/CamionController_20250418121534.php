<?php

namespace App\Http\Controllers;

use App\Models\CategoriaCamion;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoriaCamionController extends Controller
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
}
