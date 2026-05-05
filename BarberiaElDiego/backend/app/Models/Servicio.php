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

    // ⚽ ¡AQUÍ ESTÁ EL GOL! Cambiamos 'minutos' por 'duracion'
    protected $fillable = ['nombre', 'precio', 'duracion'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}   