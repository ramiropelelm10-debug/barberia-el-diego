<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reserva_id',
        'nro_factura',
        'nit_ci',
        'razon_social',
        'total',
        'pdf_url'
    ];

    // Relación: Una factura pertenece a una reserva
    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }

    // Relación: Una factura pertenece a un usuario/cliente
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}