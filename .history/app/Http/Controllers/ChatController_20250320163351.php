<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Exception;

class ChatController extends Controller
{
    /**
     * 📌 Crear un nuevo chat entre dos usuarios
     */
    public function createChat(Request $request)
    {
        $request->validate([
            'users_id' => 'required|exists:users,id',
            'users_id1' => 'required|exists:users,id|different:users_id',
        ]);

        // Verificar si ya existe un chat entre estos dos usuarios
        $chat = Chat::where(function ($query) use ($request) {
            $query->where('users_id', $request->users_id)
                ->where('users_id1', $request->users_id1);
        })->orWhere(function ($query) use ($request) {
            $query->where('users_id', $request->users_id1)
                ->where('users_id1', $request->users_id);
        })->first();

        if ($chat) {
            return response()->json(['message' => 'El chat ya existe', 'chat_id' => $chat->id], 200);
        }

        $chat = Chat::create([
            'users_id' => $request->users_id,
            'users_id1' => $request->users_id1,
            'estado' => 'activo',
            'paso' => 'inicio'
        ]);

        return response()->json(['message' => 'Chat creado exitosamente', 'chat' => $chat], 201);
    }

    /**
     * 📌 Obtener los mensajes de un chat (solo tipo texto e imagen)
     */
    public function getChatMessages($chatId)
    {
        $chat = Chat::find($chatId);

        if (!$chat) {
            return response()->json(['message' => 'Chat no encontrado'], 404);
        }

        $mensajes = Mensaje::where('chats_id', $chatId)
            ->whereIn('tipo_mensaje', ['texto', 'imagen'])
            ->orderBy('created_at', 'ASC')
            ->get();

        return response()->json($mensajes, 200);
    }

    /**
     * 📌 Obtener todos los chats de un usuario
     */
    public function getUserChats($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $chats = Chat::where('users_id', $userId)
            ->orWhere('users_id1', $userId)
            ->with(['user', 'user1'])
            ->orderBy('updated_at', 'DESC')
            ->get();

        return response()->json($chats, 200);
    }

    /**
     * 📌 Enviar un mensaje (texto o imagen)
     */
    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'chats_id' => 'required|exists:chats,id',
            'user_id' => 'required|exists:users,id',
            'tipo_mensaje' => 'required|in:texto,imagen',
            'contenido' => 'required_if:tipo_mensaje,texto|string|max:500',
            'imagen' => 'required_if:tipo_mensaje,imagen|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validation Error', 'message' => $validator->errors()], 422);
        }

        try {
            $contenido = null;

            if ($request->tipo_mensaje === 'imagen' && $request->hasFile('imagen')) {
                $contenido = $request->file('imagen')->store('imagenes_chats', 'public');
            } else {
                $contenido = $request->contenido;
            }

            $mensaje = Mensaje::create([
                'chats_id' => $request->chats_id,
                'user_id' => $request->user_id,
                'tipo_mensaje' => $request->tipo_mensaje,
                'contenido' => $contenido
            ]);

            return response()->json(['message' => 'Mensaje enviado exitosamente', 'mensaje' => $mensaje], 201);
        } catch (Exception $e) {
            return response()->json(['error' => 'Server Error', 'message' => $e->getMessage()], 500);
        }
    }
}
