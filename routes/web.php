<?php

use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\CmsImageController;
use App\Services\CmsImages;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/proyectos', [PublicSiteController::class, 'projects'])->name('projects.index');
Route::get('/proyectos/{slug}', [PublicSiteController::class, 'project'])->name('projects.show');
Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', fn () => response("User-agent: *\nSitemap: ".route('sitemap')."\n", 200, [
    'Content-Type' => 'text/plain; charset=UTF-8',
]));
Route::get('/media/{name}.webp', [PublicSiteController::class, 'media'])
    ->where('name', '[a-z0-9-]+')
    ->name('media');
Route::view('/privacidad', 'pages.privacy')->name('privacy');
Route::post('/cotizacion', QuoteController::class)->middleware('throttle:5,1')->name('quotes.store');

if (config('cms.enabled')) {
    Route::prefix('contenido')->where(['image' => CmsImages::FILE_PATTERN, 'size' => 'small|large'])->group(function () {
        Route::get('/proyectos/{slug}/{image}/{size}.webp', [CmsImageController::class, 'project'])
            ->where('slug', '[a-z0-9-]+')->withoutMiddleware('web')->name('cms.project-image');
        Route::get('/carrusel/{slide}/{image}/{size}.webp', [CmsImageController::class, 'slide'])
            ->whereNumber('slide')->withoutMiddleware('web')->name('cms.slide-image');
        Route::get('/vista-previa/{image}/{size}.webp', [CmsImageController::class, 'preview'])->name('cms.preview');
    });
}
