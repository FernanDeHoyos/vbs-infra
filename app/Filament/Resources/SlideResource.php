<?php

namespace App\Filament\Resources;

use App\Filament\CmsImageUpload;
use App\Filament\Resources\Pages\ManageSlides;
use App\Models\Slide;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SlideResource extends Resource
{
    protected static ?string $model = Slide::class;

    protected static ?string $slug = 'carrusel';

    protected static ?string $modelLabel = 'diapositiva';

    protected static ?string $pluralModelLabel = 'Carrusel';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('caption')->label('Etiqueta de navegación')->required()->maxLength(45),
            TextInput::make('eyebrow')->label('Texto superior')->maxLength(100),
            TextInput::make('lead')->label('Título')->required()->maxLength(80),
            TextInput::make('emphasis')->label('Parte destacada del título')->maxLength(80),
            Textarea::make('summary')->label('Descripción')->maxLength(280)->columnSpanFull(),
            CmsImageUpload::make('image', 'Fotografía', 1920)
                ->required(fn (?Slide $record) => ! $record?->legacy_image)
                ->helperText(fn (?Slide $record) => $record?->legacy_image
                    ? 'La imagen inicial sigue activa. Sube una nueva para reemplazarla.'
                    : 'JPEG, PNG o WebP. Máximo 8 MB y 12 megapíxeles.')
                ->columnSpanFull(),
            TextInput::make('alt')->label('Texto alternativo de la foto')->required()->maxLength(180),
            Toggle::make('published')->label('Visible en la portada')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('caption')->label('Etiqueta'),
                TextColumn::make('lead')->label('Título'),
                IconColumn::make('published')->label('Visible')->boolean(),
            ])
            ->defaultSort('position')
            ->paginated(false)
            ->reorderable('position')
            ->headerActions([CreateAction::make()->label('Nueva diapositiva')->createAnother(false)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSlides::route('/')];
    }
}
