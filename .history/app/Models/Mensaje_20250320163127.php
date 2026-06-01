<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    use HasFactory;

    protected $table = 'mensajes';

    protected $fillable = [
        'contenido',
        'chats_id',
        'user_id',
        'tipo_mensaje',
    ];

    /**
     * Relación con el chat al que pertenece el mensaje
     */
    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chats_id');
    }

    /**
     * Relación con el usuario que envió el mensaje
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
