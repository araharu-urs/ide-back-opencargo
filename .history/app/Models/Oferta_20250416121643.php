<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    use HasFactory;

    protected $table = 'ofertas';

    protected $fillable = [
        'users_id',
        'tipo',
        'estado',
        'cantidad',
        'precio_full',
        'cantidad_full',
        'precio_sencillo',
        'cantidad_sencillo',
        'paso_actual'

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function viajes()
    {
        return $this->belongsToMany(Viaje::class, 'ofertas_viajes', 'ofertas_id', 'viajes_id');
    }
}
