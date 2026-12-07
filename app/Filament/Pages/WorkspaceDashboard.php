<?php

namespace App\Filament\Pages;

use Filament\Facades\Filament;
use Filament\Pages\Dashboard;

class WorkspaceDashboard extends Dashboard
{
    protected static ?string $title = 'Inicio';

    public function mount(): void
    {
        if (Filament::auth()->user()->temporary_password_expires_at) {
            $this->redirect(Filament::getProfileUrl());
        }
    }
}
