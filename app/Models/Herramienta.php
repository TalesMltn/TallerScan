<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Herramienta extends Model
{
    protected $fillable = [
        'nombre',
        'slug',
        'categoria_id',
        'imagen',
        'marca',
        'stock',
        'descripcion',
        'visible',
        'estado',
        'codigo_barras',   // ← nuevo
    ];

    protected $casts = [
        'visible' => 'boolean',
        'stock'   => 'integer',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}