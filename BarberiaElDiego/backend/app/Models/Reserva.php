<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    // 🛡️ Defensa sólida: Los datos que permitimos guardar
    protected $fillable = [
        'user_id',
        'servicio_id',
        'barbero_id', // 👈 ¡Nuevo fichaje agregado aquí!
        'fecha',
        'hora',
        'estado',
        'notas'
    ];

    /**
     * 👤 Relación para saber qué cliente (user) hizo la reserva
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ✂️ Relación con el servicio para traer el nombre y el precio
     */
    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    /**
     * 💈 Relación para saber qué barbero atenderá la reserva
     * (Conectamos con la tabla users, pero usando la columna barbero_id)
     */
    public function barbero()
    {
        return $this->belongsTo(User::class, 'barbero_id');
    }
}