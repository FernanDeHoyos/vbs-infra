<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\SlideResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSlides extends ManageRecords
{
    protected static string $resource = SlideResource::class;

    public function getSubheading(): string
    {
        return 'Activa las diapositivas que quieres mostrar y arrástralas en el modo de reordenamiento.';
    }
}
