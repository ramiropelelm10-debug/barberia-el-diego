<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('reservas', function (Blueprint $table) {
        $table->text('notas_cliente')->nullable(); // Para que escriban: "Lo quiero bajito a los lados"
        $table->string('foto_referencia')->nullable(); // La URL de la foto que el cliente suba
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table) {
            //
        });
    }
};
