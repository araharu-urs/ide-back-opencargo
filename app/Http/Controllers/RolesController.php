<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Exception;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    /**
     * Muestra todos los usuarios con sus roles.
     */
    public function index()
    {
        try {
            $users = Role::all()->map(function ($user) {
                return [
                    'id'=>$user->id,
                    'nombre' => $user->nombre,

                ];
            });
            return response()->json($users);
        } catch (Exception $e) {
            return response($e->getMessage());
        }
    }
}
