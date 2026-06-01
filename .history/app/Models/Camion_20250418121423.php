<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camion extends Model
{
    use HasFactory;

    protected $table = 'camiones';

    protected $fillable = [
        'estado',
        'created_at',
        'updated_at',
        'users_id',
        'categorias_camiones_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaCamion::class, 'categorias_camiones_id');
    }
}
