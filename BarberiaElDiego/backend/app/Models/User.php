<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

// ⚽ 1. IMPORTAMOS A LOS NUEVOS JUGADORES (SoftDeletes y Persona)
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Persona;

// 2. AGREGA los nuevos campos al Fillable para poder guardarlos
#[Fillable(['name', 'email', 'password', 'role', 'phone', 'specialty'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    // ⚽ 3. METEMOS SOFTDELETES A LA CANCHA (junto a los demás)
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * ⚽ 4. LA JUGADA MAESTRA: RELACIÓN 1 A 1 CON PERSONA
     * Esto permite usar User::with('persona') en el controlador
     */
    public function persona()
    {
        return $this->hasOne(Persona::class);
    }
}