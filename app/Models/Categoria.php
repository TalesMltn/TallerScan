<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'slug',
        'imagen',
        'descripcion',
        'visible',
    ];

    protected $casts = [
        'visible' => 'boolean',
    ];

    public function herramientas(): HasMany
    {
        return $this->hasMany(Herramienta::class);
    }
}