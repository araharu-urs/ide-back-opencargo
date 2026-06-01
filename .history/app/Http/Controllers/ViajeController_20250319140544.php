<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Viaje;
use App\Models\User;

class ViajeController extends Controller
{
    /**
     * 📌 Listar todos los viajes
     */
    public function index()
    {
        $viajes = Viaje::with('user')->get();
        return response()->json($viajes, 200);
    }

    /**
     * 📌 Obtener los viajes de un usuario específico
     */
    public function getByUser($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $viajes = Viaje::where('users_id', $userId)->get();
        return response()->json($viajes, 200);
    }

    /**
     * 📌 Crear un nuevo viaje
     */
    public function store(Request $request)
    {
        $request->validate([
            'users_id' => 'required|exists:users,id',
            'estado' => 'nullable|string|max:45',
            'tipo' => 'nullable|string|max:45',
            'flota' => 'nullable|string|max:45',
        ]);

        $viaje = Viaje::create($request->all());

        return response()->json([
            'message' => 'Viaje creado exitosamente',
            'viaje' => $viaje
        ], 201);
    }
}
