<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Creamos a tu usuario Administrador con su ROL
        User::create([
            'name' => 'Diego Admin',
            'email' => 'admin@eldiego.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin', // <-- ¡ESTA ES LA LLAVE VIP! ( bd es 'role' o 'rol')
        ]);
    }
}