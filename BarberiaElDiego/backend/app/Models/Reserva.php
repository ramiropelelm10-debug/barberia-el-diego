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

    // Relación con el servicio para traer el precio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }
}