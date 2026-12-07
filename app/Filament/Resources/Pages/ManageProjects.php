<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\ProjectResource;
use Filament\Resources\Pages\ManageRecords;

class ManageProjects extends ManageRecords
{
    protected static string $resource = ProjectResource::class;

    public function getSubheading(): string
    {
        return 'Prepara cada ficha como borrador y marca «Publicado» cuando esté lista para el portafolio.';
    }
}
