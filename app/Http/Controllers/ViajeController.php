<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use Illuminate\Http\Request;
use App\Models\Viaje;
use App\Models\User;
use App\Models\Chat;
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
                ->where('estado', 'pendiente')
                ->get()
                ->map(function ($oferta) {
                    return [
                        'id' => $oferta->user->id,
                        'name' => $oferta->user->name,
                        'email' => $oferta->user->email,
                        'tipo' => $oferta->tipo,
                        'id_oferta' => $oferta->id,
                        'estado' => $oferta->estado,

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
                'id'                => $oferta->id,
                'user_id'           => $oferta->users_id,
                'name'              => $oferta->user->name,
                'email'             => $oferta->user->email,
                'tipo'              => $oferta->tipo,
                'estado'            => $oferta->estado,
                'precio_full'       => $oferta->precio_full ?? null,
                'cantidad_full'     => $oferta->cantidad_full ?? null,
                'precio_sencillo'   => $oferta->precio_sencillo ?? null,
                'cantidad_sencillo' => $oferta->cantidad_sencillo ?? null,
                'cantidad'          => $oferta->cantidad ?? null,
                'created_at'        => $oferta->created_at,
                'updated_at'        => $oferta->updated_at,

            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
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
                'users_id' => $viaje->users_id,
                'estado' => $viaje->estado,
                'flota' => $viaje->flota,
                'created_at' => $viaje->created_at,
                'updated_at' => $viaje->updated_at,
                'fecha_salida' => $viaje->fecha_salida,
                'fecha_llegada' => $viaje->fecha_llegada,
                'codigo_postal_origen' => $viaje->codigo_postal_origen,
                'codigo_postal_destino' => $viaje->codigo_postal_destino,
                'lugar_origen' => $viaje->lugar_origen,
                'lugar_destino' => $viaje->lugar_destino,
                'no_contenedores' => $viaje->no_contenedores,
                'tam_contenedor_num' => $viaje->tam_contenedor_num,
                'tam_contenedor_tipo' => $viaje->tam_contenedor_tipo,
                'peso_min' => $viaje->peso_min,
                'peso_max' => $viaje->peso_max,
                'modalidad' => $viaje->modalidad,
                'precio_full' => $viaje->precio_full,
                'precio_sencillo' => $viaje->precio_sencillo,
                'tipo_venta' => $viaje->tipo_venta,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Almacena una nueva oferta para un viaje.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeOferta(Request $request)
    {
        try {
            $request->validate([
                'user_id'  => 'required|exists:users,id',
                'viaje_id' => 'required|exists:viajes,id',
                'tipo'     => 'required|in:Ofertar,Tomar Carga',
            ]);
            $ofertaExistente = Oferta::where('users_id', $request->user_id)
                ->whereHas('viajes', function ($query) use ($request) {
                    $query->where('viajes.id', $request->viaje_id);
                })->first();

            if ($ofertaExistente) {
                return response()->json([
                    'message' => 'Ya has realizado una oferta para este viaje.',
                ], 409);
            }
            $oferta = null;

            if ($request->tipo == "Ofertar") {
                $request->validate([
                    'precio_full'       => 'required|numeric',
                    'cantidad_full'     => 'required|integer',
                    'precio_sencillo'   => 'required|numeric',
                    'cantidad_sencillo' => 'required|integer',
                ]);

                $oferta = Oferta::create([
                    'users_id'           => $request->user_id,
                    'tipo'               => $request->tipo,
                    'estado'             => 'pendiente',
                    'precio_full'        => $request->precio_full,
                    'cantidad_full'      => $request->cantidad_full,
                    'precio_sencillo'    => $request->precio_sencillo,
                    'cantidad_sencillo'  => $request->cantidad_sencillo,
                ]);
            } elseif ($request->tipo == "Tomar Carga") {
                $request->validate([
                    'cantidad' => 'required|integer',
                ]);

                $oferta = Oferta::create([
                    'users_id'  => $request->user_id,
                    'tipo'      => $request->tipo,
                    'estado'    => 'pendiente',
                    'cantidad'  => $request->cantidad,
                ]);
            }

            $oferta->viajes()->attach($request->viaje_id);

            return response()->json([
                'message' => 'Oferta enviada exitosamente',
                'oferta'  => $oferta,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error',
                'error'   => $e,
            ], 500);
        }
    }
    public function aceptarOferta($ofertaId)
    {
        try {
            $oferta = Oferta::find($ofertaId);

            if (!$oferta) {
                return response()->json(['message' => 'Oferta no encontrada'], 404);
            }

            $oferta->estado = 'En Proceso';
            $oferta->save();

            return response()->json([
                'message' => 'Oferta aceptada exitosamente',
                'oferta' => $oferta
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al aceptar la oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function rechazarOferta($ofertaId)
    {
        try {
            $oferta = Oferta::find($ofertaId);

            if (!$oferta) {
                return response()->json(['message' => 'Oferta no encontrada'], 404);
            }

            $oferta->estado = 'Rechazada';
            $oferta->save();

            return response()->json([
                'message' => 'Oferta rechazada exitosamente',
                'oferta' => $oferta
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al rechazar la oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function getOfertasEnProcesoByUser($userId)
    {
        try {
            $user = User::find($userId);

            if (!$user) {
                return response()->json(['message' => 'Usuario no encontrado'], 404);
            }

            // Obtener los viajes del usuario
            $viajes = Viaje::where('users_id', $userId)->pluck('id');

            // Ofertas en proceso
            $ofertasEnProceso = Oferta::where('estado', 'En Proceso')
                ->whereHas('viajes', function ($query) use ($viajes) {
                    $query->whereIn('viajes.id', $viajes);
                })
                ->with(['user', 'viajes'])
                ->get()
                ->map(function ($oferta) {
                    $viaje = $oferta->viajes->first();

                    return [
                        'id_oferta'   => $oferta->id,
                        'tipo'        => $oferta->tipo,
                        'estado'      => $oferta->estado,
                        'fecha'       => optional($viaje)->fecha_salida,
                        'origen'      => optional($viaje)->lugar_origen,
                        'destino'     => optional($viaje)->lugar_destino,
                        'viaje_id'    => optional($viaje)->id,
                        'paso_actual'     => $oferta->paso_actual,
                        // 'usuario' => [
                        //     'id'    => $oferta->user->id,
                        //     'name'  => $oferta->user->name,
                        //     'email' => $oferta->user->email,
                        // ]
                    ];
                });

            return response()->json($ofertasEnProceso, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las ofertas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function getOfertaEnProcesoDetalle($ofertaId, $userId)
{
    try {
        $oferta = Oferta::with(['user', 'viajes'])->find($ofertaId);

        if (!$oferta) {
            return response()->json(['message' => 'Oferta no encontrada'], 404);
        }

        $viaje = $oferta->viajes->first();

        // Verificar si ya hay un chat entre los dos usuarios
        $userOferta = $oferta->user->id;
        $userConsulta = (int) $userId;

        $chat = Chat::where(function ($q) use ($userOferta, $userConsulta) {
            $q->where('users_id', $userOferta)
              ->where('users_id1', $userConsulta);
        })->orWhere(function ($q) use ($userOferta, $userConsulta) {
            $q->where('users_id', $userConsulta)
              ->where('users_id1', $userOferta);
        })->first();

        // Si no existe, lo creamos
        if (!$chat) {
            $chat = Chat::create([
                'users_id'  => $userOferta,
                'users_id1' => $userConsulta,
                'estado'    => 'activo',
                'paso'      => $oferta->paso_actual ?? 0,
            ]);
        }

        return response()->json([
            'id_oferta'     => $oferta->id,
            'tipo'          => $oferta->tipo,
            'estado'        => $oferta->estado,
            'fecha'         => optional($viaje)->fecha_salida,
            'origen'        => optional($viaje)->lugar_origen,
            'destino'       => optional($viaje)->lugar_destino,
            'viaje_id'      => optional($viaje)->id,
            'paso_actual'   => $oferta->paso_actual,
            'usuario'       => [
                'id'    => $oferta->user->id,
                'name'  => $oferta->user->name,
                'email' => $oferta->user->email,
            ],
            'chat_id' => $chat->id,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error al obtener el detalle de la oferta',
            'error' => $e->getMessage()
        ], 500);
    }
}

}
