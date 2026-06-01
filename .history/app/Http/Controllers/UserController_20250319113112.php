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
            $users = User::with('role')->get();

            return response()->json($users);
        } catch (Exception $e) {
            return response($e);
        }
    }
}
