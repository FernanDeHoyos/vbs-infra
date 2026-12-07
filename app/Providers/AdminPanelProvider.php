<?php

namespace App\Providers;

use App\Filament\Pages\EditorProfile;
use App\Filament\Pages\WorkspaceDashboard;
use App\Filament\Resources\EditorAccountResource;
use App\Filament\Resources\ProjectCategoryResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\SlideResource;
use App\Filament\Widgets\WorkspaceOverview;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel->default()
            ->id('admin')
            ->path('admin')
            ->brandName('VBS Estudio')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.4rem')
            ->colors(['primary' => Color::generatePalette('#955f3f')])
            ->defaultThemeMode(ThemeMode::Light)
            ->viteTheme('resources/css/admin.css')
            ->sidebarCollapsibleOnDesktop()
            ->login()
            ->profile(EditorProfile::class, isSimple: false)
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, fn () => view('filament.login-help'))
            ->strictAuthorization()
            ->resources([SlideResource::class, ProjectResource::class, ProjectCategoryResource::class, EditorAccountResource::class])
            ->pages([WorkspaceDashboard::class])
            ->widgets([WorkspaceOverview::class])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                ValidateCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([Authenticate::class, AuthenticateSession::class], isPersistent: true);
    }
}
