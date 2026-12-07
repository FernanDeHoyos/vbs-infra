<?php

namespace App\Filament\Resources;

use App\Filament\CmsImageUpload;
use App\Filament\Resources\Pages\ManageProjects;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $slug = 'proyectos';

    protected static ?string $modelLabel = 'proyecto';

    protected static ?string $pluralModelLabel = 'Proyectos';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ficha del proyecto')->schema([
                TextInput::make('title')->label('Nombre')->required()->maxLength(140)->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                        if ($operation === 'create') {
                            $set('slug', Str::slug($state ?? ''));
                        }
                    }),
                TextInput::make('slug')->label('Identificador en la URL')->required()->maxLength(140)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->unique(ignoreRecord: true)->disabledOn('edit'),
                Select::make('project_category_id')->label('Categoría')->relationship('category', 'name')
                    ->required()->searchable()->preload(),
                TextInput::make('location')->label('Ubicación pública')->maxLength(140),
                TextInput::make('year')->label('Año de ejecución')->integer()->minValue(1900)->maxValue(2100),
                Textarea::make('description')->label('Descripción')->required()->maxLength(4000)->columnSpanFull(),
                Toggle::make('published')->label('Publicado')->default(false),
                Toggle::make('featured')->label('Destacado en la portada')->default(false),
            ])->columns(2)->columnSpanFull(),
            Section::make('Fotografías')->schema([
                CmsImageUpload::make('cover', 'Portada o foto del después')
                    ->required(fn (?Project $record) => ! $record?->legacy_cover)
                    ->helperText(fn (?Project $record) => $record?->legacy_cover
                        ? 'El proyecto ya tiene una portada. Sube otra para reemplazarla.'
                        : 'Esta será la portada de la ficha y del portafolio.'),
                CmsImageUpload::make('before', 'Foto del antes'),
                TextInput::make('cover_alt')->label('Texto alternativo de portada')->maxLength(180),
                TextInput::make('before_alt')->label('Texto alternativo del antes')->maxLength(180),
                Toggle::make('show_comparison')->label('Mostrar la comparación antes y después')
                    ->helperText('Se muestra cuando el proyecto tiene ambas fotos.')->default(true)->columnSpanFull(),
                CmsImageUpload::make('gallery', 'Fotos adicionales, renders o diseños')
                    ->multiple()->reorderable()->maxFiles(12)->maxParallelUploads(1)->columnSpanFull(),
            ])->columns(2)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Proyecto')->searchable(),
            TextColumn::make('category.name')->label('Categoría'),
            IconColumn::make('published')->label('Publicado')->boolean(),
            IconColumn::make('featured')->label('Destacado')->boolean(),
        ])
            ->defaultSort('id', 'desc')
            ->filters([SelectFilter::make('category')->label('Categoría')->relationship('category', 'name')])
            ->headerActions([CreateAction::make()->label('Nuevo proyecto')->createAnother(false)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProjects::route('/')];
    }
}
