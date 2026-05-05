<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Creamos al Administrador principal
        User::create([
            'name' => 'Diego Admin',
            'email' => 'admin@eldiego.com',
            'password' => Hash::make('password'), // 🔑  contraseña será: password
            'role' => 'admin', // Asegúrate de que tengas una columna 'role' o algo similar, si no la tienes, borra esta línea.
        ]);

        $this->command->info('¡Admin D10S creado en la cancha!');
    }
}