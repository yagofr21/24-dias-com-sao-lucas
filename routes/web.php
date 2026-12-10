<?php

use App\Http\Controllers\PublicController;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\GospelEditor;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\ReadingEditor;
use App\Support\PublicUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/meditacoes', [PublicController::class, 'index'])->name('readings.index');
Route::get('/meditacoes/{slug}', [PublicController::class, 'show'])->name('readings.show');
Route::get('/evangelho', [PublicController::class, 'gospelIndex'])->name('gospel.index');
Route::get('/evangelho/lucas-{chapter}', [PublicController::class, 'gospelShow'])->whereNumber('chapter')->name('gospel.show');
Route::get('/{slug}', [PublicController::class, 'page'])->whereIn('slug', ['o-evangelho', 'sobre-a-caminhada'])->name('pages.show');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', fn () => response("User-agent: *\nDisallow: /admin\nSitemap: ".PublicUrl::to('sitemap.xml')."\n", 200)->header('Content-Type', 'text/plain'));

Route::get('/admin/login', Login::class)->middleware('guest')->name('login');
Route::middleware(['auth', 'can:administer'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/meditacoes/criar', ReadingEditor::class)->name('readings.create');
    Route::get('/meditacoes/{reading}/editar', ReadingEditor::class)->name('readings.edit');
    Route::get('/evangelho/{gospel}/editar', GospelEditor::class)->name('gospel.edit');
    Route::get('/paginas/{page}/editar', PageEditor::class)->name('pages.edit');
    Route::post('/sair', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    })->name('logout');
});
