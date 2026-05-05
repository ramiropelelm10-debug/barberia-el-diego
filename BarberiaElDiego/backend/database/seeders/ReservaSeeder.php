<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Creamos algunos servicios si la tabla está vacía
        if (Servicio::count() == 0) {
            Servicio::create(['nombre' => 'Corte D10S', 'precio' => 100, 'duracion' => 45]);
            Servicio::create(['nombre' => 'Barba de Selección', 'precio' => 50, 'duracion' => 30]);
            Servicio::create(['nombre' => 'Combo Mundialista', 'precio' => 130, 'duracion' => 60]);
            Servicio::create(['nombre' => 'Corte Juvenil', 'precio' => 70, 'duracion' => 40]);
        }

        // 2. Creamos 10 clientes de prueba si no hay suficientes
        if (User::where('role', 'client')->count() < 5) {
            for ($i = 1; $i <= 10; $i++) {
                User::create([
                    'name' => "Cliente Prueba $i",
                    'email' => "cliente$i@ejemplo.com",
                    'password' => Hash::make('password'),
                    'role' => 'client'
                ]);
            }
        }

        $clientes = User::where('role', 'client')->pluck('id')->toArray();
        $servicios = Servicio::pluck('id')->toArray();
        $estados = ['pendiente', 'completado', 'cancelado'];

        // 3. Generamos 50 reservas aleatorias
        for ($i = 0; $i < 50; $i++) {
            // Fechas aleatorias entre el mes pasado y hoy
            $fecha = Carbon::now()->subDays(rand(0, 45)); 
            
            Reserva::create([
                'user_id' => $clientes[array_rand($clientes)],
                'servicio_id' => $servicios[array_rand($servicios)],
                'fecha' => $fecha->format('Y-m-d'),
                'hora' => rand(9, 19) . ':00:00', // Entre 9 AM y 7 PM
                'estado' => $estados[array_rand($estados)],
                'notas' => 'Reserva generada por el sistema',
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ]);
        }

        $this->command->info('¡Golazo! Se crearon 50 reservas con éxito.');
    }
}