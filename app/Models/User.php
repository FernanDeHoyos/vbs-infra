<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_editor' => 'boolean',
            'is_cms_owner' => 'boolean',
            'temporary_password_expires_at' => 'datetime',
        ];
    }

    public function canEditContent(): bool
    {
        return config('cms.enabled') && $this->is_editor === true && $this->temporary_password_expires_at === null;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && config('cms.enabled') && $this->is_editor === true
            && ($this->temporary_password_expires_at === null || $this->temporary_password_expires_at->isFuture());
    }

    public function canManageEditors(): bool
    {
        return $this->canEditContent() && $this->is_cms_owner === true;
    }

    public function replacePassword(#[\SensitiveParameter] string $password, bool $temporary = false): void
    {
        $this->password = $password;
        $this->temporary_password_expires_at = $temporary ? now()->addDay() : null;
        $this->setRememberToken(Str::random(60));
    }

    public function revokeEditorAccess(): void
    {
        $this->is_editor = false;
        $this->replacePassword(Str::random(48));
    }
}
