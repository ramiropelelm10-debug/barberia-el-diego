<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            
            // Relación con el Cliente (Usuario)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Relación con el Servicio
            $table->foreignId('servicio_id')->constrained('services')->onDelete('cascade');
            
            // Datos de la Cita
            $table->date('fecha');
            $table->time('hora');
            
            // Estado de la reserva (Clave para las estadísticas)
            // Valores: 'pendiente', 'completado', 'cancelado'
            $table->string('estado')->default('pendiente');
            
            $table->text('notas')->nullable(); // Por si el cliente pide algo especial
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};