<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // El Dueño (Admin)
        User::create([
            'name' => 'Diego Administrador',
            'email' => 'admin@eldiego.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
    
        // El Barbero Estrella
        User::create([
            'name' => 'Marcos Barbero',
            'email' => 'barbero@eldiego.com',
            'password' => Hash::make('barber123'),
            'role' => 'barber',
            'specialty' => 'Cortes modernos y barba',
            'phone' => '77712345',
        ]);

        // Un Cliente de prueba
        User::create([
            'name' => 'Juan Cliente',
            'email' => 'cliente@eldiego.com',
            'password' => Hash::make('client123'),
            'role' => 'client',
            'phone' => '70011223',
        ]);
    }
}