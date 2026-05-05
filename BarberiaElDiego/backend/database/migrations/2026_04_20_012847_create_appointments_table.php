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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        // Relaciones
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Cliente
        $table->foreignId('barber_id')->constrained('users')->onDelete('cascade'); // Barbero
        $table->foreignId('service_id')->constrained('services'); // Servicio elegido
        
        // Datos de la cita
        $table->dateTime('fecha_inicio'); 
        $table->text('nota_cliente')->nullable();
        $table->text('foto_referencia_base64')->nullable(); // Para guardar la imagen que suba el cliente
        
        // Lógica de facturación (Admin)
        $table->decimal('precio_final', 8, 2); // Se guarda el precio al momento de reservar
        
        // Estados: pendiente, confirmada, completada, facturada, cancelada
        $table->string('estado')->default('pendiente'); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
