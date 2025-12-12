<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Usamos Illuminate\Database\Eloquent\Relations\Pivot para la tabla intermedia
class participacion extends Pivot
{
    use HasFactory;

    protected $table = 'participacion';
    protected $primaryKey = 'id_participacion';

    protected $fillable = [
        'id_salida',
        'id_usuario',
        'estado',
        'fecha_confirmacion',
    ];

    // --- Relaciones ---

    // Una participación pertenece a una salida
    public function salida(): BelongsTo
    {
        return $this->belongsTo(salidas::class, 'id_salida', 'id_salida');
    }

    // Una participación pertenece a un usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(usuarios::class, 'id_usuario', 'id_usuario');
    }
}