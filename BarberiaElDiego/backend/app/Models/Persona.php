<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    use HasFactory, SoftDeletes;

    // Permitimos que se guarden estos datos
    protected $fillable = [
        'user_id',
        'nombre',
        'telefono'
    ];

    /**
     * ⚽ RELACIÓN INVERSA: Una persona pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}