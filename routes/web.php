<?php

use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\QuoteController;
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
