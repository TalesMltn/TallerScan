<?php

namespace App\Filament\Resources\CategoriaResource\Pages;

use App\Filament\Resources\CategoriaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCategoria extends CreateRecord
{
    protected static string $resource = CategoriaResource::class;

    /**
     * Redirige SIEMPRE al index (lista) después de crear
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Opcional: Si también quieres que "Create & create another" redirija al index
     * (en vez de volver al create vacío)
     */
    protected function getCreateAnotherUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Opcional: Cambia el texto del botón "Create" a español
     */
    protected function getCreateFormAction(): Actions\Action
    {
        return parent::getCreateFormAction()
            ->label('Crear Categoría');
    }

    protected function getCreateAnotherFormAction(): Actions\Action
    {
        return parent::getCreateAnotherFormAction()
            ->label('Crear y crear otra');
    }

    protected function getCancelFormAction(): Actions\Action
    {
        return parent::getCancelFormAction()
            ->label('Cancelar');
    }
}