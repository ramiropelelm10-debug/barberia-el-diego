<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Service::create([
        'nombre' => 'Corte de Cabello',
        'descripcion' => 'Corte clásico con tijera y máquina',
        'precio' => 50.00,
        'duracion_minutos' => 30,
    ]);

    \App\Models\Service::create([
        'nombre' => 'Perfilado de Barba',
        'descripcion' => 'Diseño y afeitado con toalla caliente',
        'precio' => 35.00,
        'duracion_minutos' => 20,
    ]);
}   
}
