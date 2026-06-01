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
                    'description' => 'Agente transportista de la central de TRNSPRT', // Puedes modificar esta descripción
                    'rol' => $user->role ? $user->role->nombre : 'Sin rol'
                ];
            });
            return response()->json($users);
        } catch (Exception $e) {
            return response($e);
        }
    }
}
