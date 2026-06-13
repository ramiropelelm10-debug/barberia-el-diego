<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

// 1. Importa los traits y clases de relaciones externas
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Persona;

// 2. Permite la asignación masiva para los atributos listados
#[Fillable(['name', 'email', 'password', 'role', 'phone', 'specialty'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    // 3. Aplica los comportamientos de seguridad, tokens y borrado lógico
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
     * Establece la relación uno a uno con el modelo Persona.
     * Facilita la recuperación de datos usando User::with('persona') en los controladores.
     */
    public function persona()
    {
        return $this->hasOne(Persona::class);
    }
}