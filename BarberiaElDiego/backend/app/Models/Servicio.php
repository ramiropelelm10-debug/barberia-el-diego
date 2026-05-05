<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Servicio extends Model 
{
    use SoftDeletes;

    // --- AÑADE ESTA LÍNEA AQUÍ ---
    protected $table = 'services'; 
    // ----------------------------

    protected $fillable = ['nombre', 'precio', 'minutos'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}