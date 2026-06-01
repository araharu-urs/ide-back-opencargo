<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Muestra todos los usuarios con sus roles.
     */
    public function index()
    {
        try {
            $users = User::with('role')->get()->map(function ($user) {
                return [
                    'name' => $user->name,
                    'initial' => strtoupper(substr($user->name, 0, 1)),
                    'description' => 'N/A',
                    'rol' => $user->role->nombre
                ];
            });
            return response()->json($users);
        } catch (Exception $e) {
            return response($e->getMessage());
        }
    }
    public function updateNotificationToken(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'token_notificacion' => 'required|string|max:255',
        ]);

        try {
            $user = User::findOrFail($request->user_id);
            $user->token_notificacion = $request->token_notificacion;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Token actualizado correctamente.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el token.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
