<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\EditorAccountResource;
use App\Filament\Resources\ProjectCategoryResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\SlideResource;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Slide;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

class WorkspaceOverview extends Widget
{
    protected string $view = 'filament.workspace-overview';

    protected int | string | array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return Filament::auth()->user()?->canEditContent() === true;
    }

    protected function getViewData(): array
    {
        $cards = [
            [
                'title' => 'Proyectos y galerías',
                'description' => 'Edita fichas, cambia las fotos y publica tus proyectos.',
                'detail' => Project::where('published', true)->count().' publicados',
                'url' => ProjectResource::getUrl(),
                'icon' => Heroicon::OutlinedRectangleStack,
            ],
            [
                'title' => 'Carrusel',
                'description' => 'Organiza las imágenes y los textos de la portada.',
                'detail' => Slide::where('published', true)->count().' visibles',
                'url' => SlideResource::getUrl(),
                'icon' => Heroicon::OutlinedPhoto,
            ],
            [
                'title' => 'Categorías',
                'description' => 'Organiza los filtros que aparecen en el portafolio.',
                'detail' => ProjectCategory::count().' en el portafolio',
                'url' => ProjectCategoryResource::getUrl(),
                'icon' => Heroicon::OutlinedTag,
            ],
        ];

        if (Filament::auth()->user()->canManageEditors()) {
            $cards[] = [
                'title' => 'Equipo',
                'description' => 'Agrega editores y recupera el acceso de una cuenta.',
                'detail' => 'Acceso privado',
                'url' => EditorAccountResource::getUrl(),
                'icon' => Heroicon::OutlinedUserGroup,
            ];
        }

        return ['cards' => $cards];
    }
}
