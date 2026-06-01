<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use Illuminate\Http\Request;
use App\Models\Viaje;
use App\Models\User;
use Exception;

class ViajeController extends Controller
{
    /**
     * 📌 Listar todos los viajes
     */
    public function index()
    {
        $viajes = Viaje::all();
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
    /**
     * 📌 Obtener las ofertas de un viaje específico
     */
    public function getOfertasByViaje($viajeId)
    {
        try {
            $viaje = Viaje::find($viajeId);

            if (!$viaje) {
                return response()->json(['message' => 'Viaje no encontrado'], 404);
            }

            $usuariosOfertando = $viaje->ofertas()
                ->with('user')
                ->get()
                ->map(function ($oferta) {
                    return [
                        'id' => $oferta->user->id,
                        'name' => $oferta->user->name,
                        'email' => $oferta->user->email,
                        'flota' => $oferta->flota,
                        'estado' => $oferta->estado,
                        'precio' => $oferta->precio,
                    ];
                });

            return response()->json($usuariosOfertando, 200);
        } catch (Exception $e) {
            return response()->json($e, 500);
        }
    }
    /**
     * 📌 Obtener el detalle de una oferta específica
     */
    public function getOfertaDetalle($ofertaId)
    {
        try {
            $oferta = Oferta::with('user', 'viajes')->find($ofertaId);

            if (!$oferta) {
                return response()->json(['message' => 'Oferta no encontrada'], 404);
            }

            return response()->json([
                'id' => $oferta->id,
                'name' => $oferta->user->name,
                'email' => $oferta->user->email,
                'flota' => $oferta->flota,
                'estado' => $oferta->estado,
                'precio' => $oferta->precio,

            ], 200);
        } catch (Exception $e) {
            return response()->json(['error' => 'Error interno del servidor', 'message' => $e->getMessage()], 500);
        }
    }
    /**
 * 📌 Obtener el detalle de un viaje específico
 */
public function getViajeDetalle($viajeId)
{
    try {
        $viaje = Viaje::find($viajeId);

        if (!$viaje) {
            return response()->json(['message' => 'Viaje no encontrado'], 404);
        }

        return response()->json([
            'id' => $viaje->id,
            'estado' => $viaje->estado,
            'tipo' => $viaje->tipo,
            'flota' => $viaje->flota,
            'origen' => $viaje->origen,
            'destino' => $viaje->destino,
            'fecha_salida' => $viaje->fecha_salida,
            'fecha_llegada' => $viaje->fecha_llegada,

        ], 200);
    } catch (Exception $e) {
        return response()->json(['error' => 'Error interno del servidor', 'message' => $e->getMessage()], 500);
    }
}

}
