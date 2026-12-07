<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cms:deploy', function (): int {
    if (! config('cms.enabled')) {
        return 0;
    }

    if (! function_exists('imagewebp') || ! (imagetypes() & IMG_WEBP)) {
        $this->error('Habilita GD con WebP en la versión PHP que usa el despliegue.');

        return 1;
    }

    return $this->call('migrate', ['--force' => true]);
})->purpose('Aplica migraciones cuando el CMS está habilitado');
