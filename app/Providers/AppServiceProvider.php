<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Slide;
use App\Models\User;
use App\Policies\ContentPolicy;
use App\Policies\EditorAccountPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (config('cms.enabled')) {
            $this->app->register(AdminPanelProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, EditorAccountPolicy::class);

        foreach ([Project::class, ProjectCategory::class, Slide::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }
    }
}
