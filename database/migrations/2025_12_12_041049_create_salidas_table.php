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
        Schema::create('salidas', function (Blueprint $table) {
            $table->id('id_salida'); // INT PRIMARY KEY, AUTO_INCREMENT
            
            // Columna y Clave Foránea para el Organizador
            // Usamos constrained() para la convención de nombres y onDelete('cascade')
            $table->foreignId('id_organizador')->constrained('usuarios', 'id_usuario')->onDelete('cascade');
            
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_hora_inicio');
            $table->string('ubicacion', 255)->nullable();
            
            // fecha_creacion puede manejarse con el timestamp por defecto de Laravel
            $table->timestamps(); // Esto crea las columnas created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};