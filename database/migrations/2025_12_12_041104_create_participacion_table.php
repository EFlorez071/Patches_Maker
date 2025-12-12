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
        Schema::create('participacion', function (Blueprint $table) {
            $table->id('id_participacion'); // INT PRIMARY KEY, AUTO_INCREMENT
            
            // Claves Foráneas
            $table->foreignId('id_salida')->constrained('salidas', 'id_salida')->onDelete('cascade');
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario')->onDelete('cascade');
            
            $table->enum('estado', ['Asiste', 'Pendiente', 'No Asiste'])->default('Pendiente');
            $table->dateTime('fecha_confirmacion')->nullable();
            
            // Clave Única para asegurar que un usuario solo participa una vez en una salida.
            $table->unique(['id_salida', 'id_usuario'], 'uk_participacion');
            
            $table->timestamps(); // Opcional, para created_at/updated_at de la participación
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participacion');
    }
};