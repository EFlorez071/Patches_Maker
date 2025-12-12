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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario'); // INT PRIMARY KEY, AUTO_INCREMENT
            $table->string('nombre', 100);
            $table->string('email', 150)->unique();
            $table->string('password_hash', 255);
            $table->timestamp('fecha_registro')->useCurrent(); // DATETIME DEFAULT CURRENT_TIMESTAMP
            // Aunque Laravel automáticamente añade created_at/updated_at, mantengo fecha_registro
            // para ser fiel al esquema de MySQL, pero es opcional si usas los timestamps de Laravel.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};