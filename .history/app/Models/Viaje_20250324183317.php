<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    use HasFactory;

    protected $table = 'viajes'; // Nombre de la tabla

    protected $fillable = [
        'users_id',
        'estado',
        'tipo',
        'flota',
        'created_at',
        'updated_at',
        'origen',
        'destino',
        'fecha_salida',
        'fecha_llegada',
        'codigo_postal_origen',
        'codigo_postal_destino',
        'lugar_origen',
        'lugar_destino',
        'no_contenedores',
        'tam_contenedor_num',
        'tam_contenedor_tipo',
        'peso_min',
        'peso_max',
        'modalidad',
        'precio_full',
        'precio_sencillo',

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
    public function ofertas()
    {
        return $this->belongsToMany(Oferta::class, 'ofertas_viajes', 'viajes_id', 'ofertas_id');
    }
}
