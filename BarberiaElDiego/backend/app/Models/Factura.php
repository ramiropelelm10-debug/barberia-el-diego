<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'reserva_id',
        'monto_total',
        'fecha_emision'
    ];

    // Relación: Una factura pertenece a una reserva
    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }
}