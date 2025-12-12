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
        Schema::create('gastos', function (Blueprint $table) {
            $table->id('id_gasto'); // INT PRIMARY KEY, AUTO_INCREMENT
            
            // Claves Foráneas
            $table->foreignId('id_salida')->constrained('salidas', 'id_salida')->onDelete('cascade');
            // Usamos onDelete('restrict') para evitar que se borre un usuario que tiene gastos registrados.
            $table->foreignId('id_pagador')->constrained('usuarios', 'id_usuario')->onDelete('restrict'); 
            
            $table->string('descripcion', 255);
            $table->decimal('monto', 10, 2); // DECIMAL(10, 2)
            
            // fecha_gasto puede manejarse con created_at de Laravel
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};