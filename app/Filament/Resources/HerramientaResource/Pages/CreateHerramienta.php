<?php

namespace App\Filament\Resources\HerramientaResource\Pages;

use App\Filament\Resources\HerramientaResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Herramienta;

class CreateHerramienta extends CreateRecord
{
    protected static string $resource = HerramientaResource::class;

    protected function afterCreate(): void
    {
        $herramienta = $this->record;

        // Genera código único: HR + ID con ceros (ej: HR-00001)
        $codigo = 'HR-' . str_pad($herramienta->id, 5, '0', STR_PAD_LEFT);

        $herramienta->codigo_barras = $codigo;
        $herramienta->saveQuietly(); // Guarda sin eventos
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}