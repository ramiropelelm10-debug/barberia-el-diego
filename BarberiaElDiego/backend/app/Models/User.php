<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- 1. IMPORTANTE: Importa esto
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

// 2. AGREGA los nuevos campos al Fillable para poder guardarlos
#[Fillable(['name', 'email', 'password', 'role', 'phone', 'specialty'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    // 3. AGREGA HasApiTokens aquí dentro
    use HasApiTokens, HasFactory, Notifiable;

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
}