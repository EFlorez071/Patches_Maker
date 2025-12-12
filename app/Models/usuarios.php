<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class usuarios extends Authenticatable
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'usuarios';

    // Clave primaria no estándar
    protected $primaryKey = 'id_usuario';

    // Columnas que pueden ser asignadas masivamente (fillable)
    protected $fillable = [
        'nombre',
        'email',
        'password_hash',
        // 'fecha_registro' se maneja por defecto o en la migración
    ];

    // Mapeo del campo de contraseña (usamos password_hash en la BD)
    protected $hidden = [
        'password_hash', 
    ];

    // Indicamos que el campo de contraseña en la base de datos es 'password_hash'
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // --- Relaciones ---

    // Un usuario puede organizar muchas salidas
    public function salidasOrganizadas(): HasMany
    {
        return $this->hasMany(salidas::class, 'id_organizador', 'id_usuario');
    }

    // Un usuario puede participar en muchas salidas (a través de la tabla 'participacion')
    public function participaciones(): HasMany
    {
        return $this->hasMany(Participacion::class, 'id_usuario', 'id_usuario');
    }

    // Un usuario puede haber pagado muchos gastos
    public function gastosPagados(): HasMany
    {
        return $this->hasMany(gastos::class, 'id_pagador', 'id_usuario');
    }
}