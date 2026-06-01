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
                    'initial' => strtoupper(substr($user->name, 0, 1)), // Obtiene la primera letra en mayúscula
                    'description' => 'N/A', // Puedes modificar esta descripción
                    'rol' => $user->role->nombre
                ];
            });
            return response()->json($users);
        } catch (Exception $e) {
            return response($e->getMessage());
        }
    }
}
