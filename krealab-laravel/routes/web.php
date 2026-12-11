<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio público
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/blog/feed.xml', [SitemapController::class, 'feed'])->name('blog.feed');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::middleware('locale:es')->group(function () {
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/categoria/{category}', [BlogController::class, 'index'])->name('blog.category');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])
        ->where('slug', '[a-z0-9\-]+')
        ->name('blog.show');
});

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
        Route::get('/', [AuthController::class, 'create'])->name('login');
        Route::post('/', [AuthController::class, 'store'])
            ->middleware('throttle:admin-login')
            ->name('login.store');
    });

    Route::redirect('/login', '/'.config('krealab.admin_path'));

    Route::middleware(['auth', 'auth.session'])->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');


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

        Route::get('/blog', [PostController::class, 'index'])->name('posts.index');
        Route::get('/blog/nuevo', [PostController::class, 'create'])->name('posts.create');
        Route::post('/blog', [PostController::class, 'store'])->name('posts.store');
        Route::get('/blog/{post}/editar', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/blog/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/blog/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
        Route::patch('/blog/{post}/publicar', [PostController::class, 'toggle'])->name('posts.toggle');

        Route::get('/clientes', [ClientController::class, 'index'])->name('clients.index');
        Route::post('/clientes', [ClientController::class, 'store'])->name('clients.store');
        Route::put('/clientes/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::delete('/clientes/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
        Route::patch('/clientes/{client}/estado', [ClientController::class, 'toggle'])->name('clients.toggle');
        Route::patch('/clientes/{client}/mover/{direction}', [ClientController::class, 'move'])
            ->whereIn('direction', ['up', 'down'])
            ->name('clients.move');

        Route::get('/mensajes', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/mensajes/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::delete('/mensajes/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/cuenta', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/cuenta', [AccountController::class, 'update'])->name('account.update');
    });
});
