<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class salidas extends Model
{
    use HasFactory;

    protected $table = 'salidas';
    protected $primaryKey = 'id_salida';

    protected $fillable = [
        'id_organizador',
        'titulo',
        'descripcion',
        'fecha_hora_inicio',
        'ubicacion',
    ];

    // --- Relaciones ---

    // La salida pertenece a un organizador (Usuario)
    public function organizador(): BelongsTo
    {
        return $this->belongsTo(usuarios::class, 'id_organizador', 'id_usuario');
    }

    // Una salida tiene muchos gastos
    public function gastos(): HasMany
    {
        return $this->hasMany(gastos::class, 'id_salida', 'id_salida');
    }

    // Una salida tiene muchas participaciones
    public function participaciones(): HasMany
    {
        return $this->hasMany(Participacion::class, 'id_salida', 'id_salida');
    }

    // Una salida tiene muchos participantes (relación N:M)
    public function participantes(): BelongsToMany
    {
        return $this->belongsToMany(usuarios::class, 'participacion', 'id_salida', 'id_usuario')
            ->using(Participacion::class) // Indica el modelo de tabla pivote
            ->withPivot('estado', 'fecha_confirmacion'); // Incluye campos extra de la tabla pivote
    }
}