<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'servicio_id',
        'fecha',
        'hora',
        'estado',
        'notas'
    ];
// Relación para saber qué cliente hizo la reserva
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Relación con el servicio para traer el precio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }
}