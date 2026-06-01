<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Event;
use Pusher\Pusher;

class ChatController extends Controller
{
    public function createChat(Request $request)
    {
        $request->validate([
            'users_id' => 'required|exists:users,id',
            'users_id1' => 'required|exists:users,id|different:users_id',
        ]);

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
            ->with(['user', 'user1', 'mensajes' => function ($query) {
                $query->latest(); // Para obtener el último mensaje
            }])
            ->orderBy('updated_at', 'DESC')
            ->get();

        $resultado = $chats->map(function ($chat) use ($userId) {
            $otroUsuario = $chat->users_id == $userId ? $chat->user1 : $chat->user;
            $ultimoMensaje = $chat->mensajes->first();

            return [
                'id' => $chat->id,
                'nombre' => $otroUsuario->name,
                'inicial' => strtoupper(substr($otroUsuario->name, 0, 1)),
                'ultimo_mensaje' => $ultimoMensaje?->contenido ?? 'Sin mensajes',
                'hora_ultimo_mensaje' => $ultimoMensaje?->created_at
                    ? date('H:i', strtotime($ultimoMensaje->created_at))
                    : null,
            ];
        });

        return response()->json($resultado, 200);
    }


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

            $chat = Chat::find($request->chats_id);

            if (!$chat) {
                return response()->json(['error' => 'Chat no encontrado'], 404);
            }

            // Determinar el receptor del mensaje
            $senderId = $request->user_id;
            $receiverId = $chat->users_id == $senderId ? $chat->users_id1 : $chat->users_id;

            $sender = User::find($senderId);

            $pusher = new Pusher(
                config('broadcasting.connections.pusher.key'),
                config('broadcasting.connections.pusher.secret'),
                config('broadcasting.connections.pusher.app_id'),
                [
                    'cluster' => config('broadcasting.connections.pusher.options.cluster'),
                    'useTLS' => true,
                ]
            );

            // ✅ Evento dentro del canal de chat
            $pusher->trigger("chat.{$chat->id}", 'new-message', [
                'sala_id' => $chat->id,
                'mensaje' => [
                    'contenido' => $contenido,
                    'tipo_mensaje' => $request->tipo_mensaje,
                    'enviado_por' => $sender->name,
                    'user_id' => $sender->id,
                    'created_at' => $mensaje->created_at->toDateTimeString(),
                ]
            ]);

            // ✅ Evento para notificación personal del receptor
            $pusher->trigger("user.{$receiverId}", 'notificacion-general', [
                'title' => 'Nuevo Mensaje',
                'message' => 'Has recibido un mensaje de ' . $sender->name,
                'image' => null // podrías agregar avatar si tienes
            ]);

            return response()->json([
                'message' => 'Mensaje enviado exitosamente',
                'mensaje' => $mensaje
            ], 201);

        } catch (Exception $e) {
            return response()->json(['error' => 'Server Error', 'message' => $e->getMessage()], 500);
        }
    }

    public function getChatInfo($chatId, $currentUserId)
    {
        $chat = Chat::with(['user', 'user1'])->find($chatId);

        if (!$chat) {
            return response()->json(['message' => 'Chat no encontrado'], 404);
        }

        // Determinar cuál es el otro usuario del chat
        if ($chat->users_id == $currentUserId) {
            $contact = $chat->user1;
        } elseif ($chat->users_id1 == $currentUserId) {
            $contact = $chat->user;
        } else {
            return response()->json(['message' => 'Este usuario no pertenece a este chat'], 403);
        }

        return response()->json([
            'nombre' => $contact->name,
            'inicial' => substr($contact->name, 0, 1),
            'estado' => $chat->estado ?? 'Offline'
        ]);
    }


}
