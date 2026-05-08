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
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            // Conectamos la factura con la reserva original
            $table->foreignId('reserva_id')->constrained('reservas')->onDelete('cascade');
            // Cuánta plata entró (Ej: 100.00)
            $table->decimal('monto_total', 8, 2); 
            // Fecha y hora exacta del cobro
            $table->timestamp('fecha_emision'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
