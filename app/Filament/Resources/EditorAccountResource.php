<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\ManageEditors;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class EditorAccountResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'equipo';

    protected static ?string $modelLabel = 'editor';

    protected static ?string $pluralModelLabel = 'Equipo';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?int $navigationSort = 10;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_cms_owner', false);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nombre')->required()->maxLength(255),
            TextInput::make('email')->label('Correo de acceso')->email()->required()->maxLength(255)
                ->mutateStateForValidationUsing(fn (?string $state) => Str::lower(trim((string) $state)))
                ->dehydrateStateUsing(fn (?string $state) => Str::lower(trim((string) $state)))
                ->unique(ignoreRecord: true)->disabledOn('edit'),
            self::temporaryPassword()->visibleOn('create'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nombre')->searchable(),
                TextColumn::make('email')->label('Correo')->searchable(),
                TextColumn::make('access_status')->label('Acceso')->badge()
                    ->state(fn (User $record) => match (true) {
                        ! $record->is_editor => 'Suspendido',
                        $record->temporary_password_expires_at === null => 'Activo',
                        $record->temporary_password_expires_at->isFuture() => 'Clave temporal',
                        default => 'Clave vencida',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Activo' => 'success',
                        'Clave temporal' => 'warning',
                        'Clave vencida' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('name')
            ->headerActions([
                CreateAction::make()->label('Agregar editor')
                    ->modalHeading('Agregar editor')
                    ->modalDescription('Entrega la clave en persona o por un canal privado después de verificar la identidad del editor.')
                    ->createAnother(false)
                    ->using(function (array $data): User {
                        $editor = new User(['name' => $data['name'], 'email' => $data['email']]);
                        $editor->is_editor = true;
                        $editor->replacePassword($data['temporary_password'], temporary: true);
                        $editor->save();

                        return $editor;
                    }),
            ])
            ->recordActions([
                EditAction::make()->label('Editar nombre'),
                Action::make('resetPassword')
                    ->label(fn (User $record) => $record->is_editor ? 'Restablecer clave' : 'Restaurar acceso')
                    ->icon(Heroicon::OutlinedKey)
                    ->authorize(fn (User $record) => Gate::allows('update', $record))
                    ->modalHeading('Emitir una clave temporal')
                    ->modalDescription('Copia la clave antes de guardar. Al guardarla, la anterior y sus sesiones pierden acceso.')
                    ->modalSubmitActionLabel('Guardar clave')
                    ->schema([self::temporaryPassword()])
                    ->successNotificationTitle('Clave temporal actualizada')
                    ->action(function (User $record, array $data): void {
                        DB::transaction(function () use ($record, $data): void {
                            $editor = User::lockForUpdate()->findOrFail($record->id);
                            Gate::authorize('update', $editor);
                            $editor->is_editor = true;
                            $editor->replacePassword($data['temporary_password'], temporary: true);
                            $editor->save();
                        });
                    }),
                Action::make('suspend')
                    ->label('Suspender')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color('danger')
                    ->visible(fn (User $record) => $record->is_editor)
                    ->authorize(fn (User $record) => Gate::allows('update', $record))
                    ->requiresConfirmation()
                    ->modalDescription('El editor perderá el acceso. Para reactivarlo, emite una nueva clave temporal.')
                    ->successNotificationTitle('Acceso suspendido')
                    ->action(function (User $record): void {
                        DB::transaction(function () use ($record): void {
                            $editor = User::lockForUpdate()->findOrFail($record->id);
                            Gate::authorize('update', $editor);
                            $editor->revokeEditorAccess();
                            $editor->save();
                        });
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageEditors::route('/')];
    }

    private static function temporaryPassword(): TextInput
    {
        return TextInput::make('temporary_password')
            ->label('Clave temporal')
            ->default(fn () => Str::password(20, symbols: false))
            ->password()->revealable()->readOnly()->required()
            ->regex('/^[a-zA-Z0-9]{20}$/D')
            ->helperText('Pulsa el ojo para verla y cópiala antes de guardar. Caduca en 24 horas.');
    }
}
