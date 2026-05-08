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
        Schema::table('reservas', function (Blueprint $table) {
            // Agregamos la columna barbero_id, permitimos que sea nula
            $table->unsignedBigInteger('barbero_id')->nullable()->after('servicio_id');
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table) {
            // Por si necesitamos revertir los cambios
            $table->dropColumn('barbero_id');
        });
    } 
};
