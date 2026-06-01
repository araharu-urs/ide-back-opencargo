<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaCamion extends Model
{
    use HasFactory;

    protected $table = 'categorias_camiones';

    protected $fillable = [
        'categoria',
        'created_at',
        'updated_at',
    ];

    public function camiones()
    {
        return $this->hasMany(Camion::class, 'categorias_camiones_id');
    }
}
