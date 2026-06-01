<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chats';

    protected $fillable = [
        'users_id',
        'users_id1',
        'estado',
        'paso',
    ];

    /**
     * Relación con los usuarios (Usuario que inicia el chat)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    /**
     * Relación con los usuarios (Usuario receptor del chat)
     */
    public function user1()
    {
        return $this->belongsTo(User::class, 'users_id1');
    }

    /**
     * Relación con los mensajes del chat
     */
    public function mensajes()
    {
        return $this->hasMany(Mensaje::class, 'chats_id');
    }
}
