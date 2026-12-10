<?php

use App\Http\Controllers\PublicController;
use App\Support\PublicUrl;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/meditacoes', [PublicController::class, 'index'])->name('readings.index');
Route::get('/meditacoes/{slug}', [PublicController::class, 'show'])->name('readings.show');
Route::get('/evangelho', [PublicController::class, 'gospelIndex'])->name('gospel.index');
Route::get('/evangelho/lucas-{chapter}', [PublicController::class, 'gospelShow'])->whereNumber('chapter')->name('gospel.show');
Route::get('/{slug}', [PublicController::class, 'page'])->whereIn('slug', ['o-evangelho', 'sobre-a-caminhada'])->name('pages.show');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', fn () => response("User-agent: *\nAllow: /\nSitemap: ".PublicUrl::to('sitemap.xml')."\n", 200)->header('Content-Type', 'text/plain'));
