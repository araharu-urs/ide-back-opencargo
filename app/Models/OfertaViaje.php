<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfertaViaje extends Model
{
    use HasFactory;

    protected $table = 'ofertas_viajes';

    protected $fillable = [
        'ofertas_id',
        'viajes_id',
    ];

    public function oferta()
    {
        return $this->belongsTo(Oferta::class, 'ofertas_id');
    }

    public function viaje()
    {
        return $this->belongsTo(Viaje::class, 'viajes_id');
    }
}
