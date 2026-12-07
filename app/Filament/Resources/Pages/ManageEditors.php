<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\EditorAccountResource;
use Filament\Resources\Pages\ManageRecords;

class ManageEditors extends ManageRecords
{
    protected static string $resource = EditorAccountResource::class;

    public function getSubheading(): string
    {
        return 'Crea cuentas privadas para el equipo y recupera el acceso con una clave temporal.';
    }
}
