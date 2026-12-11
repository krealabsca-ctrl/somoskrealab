<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio público
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->middleware('locale:es')->name('home');
Route::get('/{locale}', HomeController::class)
    ->whereIn('locale', ['en', 'pt'])
    ->middleware('locale')
    ->name('home.locale');

Route::post('/contacto', ContactController::class)
    ->middleware('throttle:contact')
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| Panel de administración (solo usuarios autenticados)
|--------------------------------------------------------------------------
*/
Route::prefix(config('krealab.admin_path'))->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])
            ->middleware('throttle:admin-login')
            ->name('login.store');
    });

    Route::middleware(['auth', 'auth.session'])->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

        Route::redirect('/', '/'.config('krealab.admin_path').'/proyectos')->name('home');

        Route::get('/proyectos', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/proyectos/nuevo', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/proyectos', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/proyectos/{project}/editar', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/proyectos/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/proyectos/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::patch('/proyectos/{project}/estado/{field}', [ProjectController::class, 'toggle'])
            ->whereIn('field', ['is_published', 'is_featured'])
            ->name('projects.toggle');
        Route::patch('/proyectos/{project}/mover/{direction}', [ProjectController::class, 'move'])
            ->whereIn('direction', ['up', 'down'])
            ->name('projects.move');

        Route::get('/mensajes', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/mensajes/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::delete('/mensajes/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/cuenta', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/cuenta', [AccountController::class, 'update'])->name('account.update');
    });
});
