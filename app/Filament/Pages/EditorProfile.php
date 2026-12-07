<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Auth\Pages\EditProfile;
use Filament\Facades\Filament;
use Filament\Schemas\Components\Component;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EditorProfile extends EditProfile
{
    protected static ?string $title = 'Mi cuenta';

    private bool $passwordChanged = false;

    public function getSubheading(): ?string
    {
        return $this->getUser()->temporary_password_expires_at
            ? 'Usa la clave temporal como contraseña actual. Después de guardar, vuelve a iniciar sesión con tu nueva contraseña.'
            : null;
    }

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->disabled()->dehydrated(false);
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->minLength(12)->maxLength(72)
            ->required(fn (): bool => $this->getUser()->temporary_password_expires_at !== null)
            ->rule(fn () => function (string $attribute, string $value, callable $fail): void {
                if (strlen($value) > 72) {
                    $fail('Usa una contraseña de hasta 72 bytes.');

                    return;
                }

                if (Hash::check($value, $this->getUser()->getAuthPassword())) {
                    $fail('Elige una contraseña distinta de la actual.');
                }
            });
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if (array_key_exists('password', $data)) {
            $this->passwordChanged = true;
            /** @var User $record */
            $record->temporary_password_expires_at = null;
            $record->setRememberToken(Str::random(60));
        }

        unset($data['email']);

        return parent::handleRecordUpdate($record, $data);
    }

    protected function getRedirectUrl(): ?string
    {
        if (! $this->passwordChanged) {
            return Filament::getCurrentOrDefaultPanel()->getUrl();
        }

        Filament::auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        return Filament::getLoginUrl();
    }
}
