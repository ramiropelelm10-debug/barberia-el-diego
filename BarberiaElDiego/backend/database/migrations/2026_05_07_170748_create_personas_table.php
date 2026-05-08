<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            // Esta línea es LA MAGIA que lo conecta con la tabla users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->string('nombre');
            $table->string('telefono')->nullable();
            
            $table->timestamps();
            $table->softDeletes(); // Le ponemos softDeletes también para mayor seguridad
        });
    }

    public function down()
    {
        Schema::dropIfExists('personas');
    }
};