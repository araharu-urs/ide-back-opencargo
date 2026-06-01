<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Muestra todos los usuarios con sus roles.
     */
    public function index()
    {
        $users = User::with('role')->get();

        return response()->json($users);
    }
}
