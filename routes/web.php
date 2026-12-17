<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\Portal\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio público
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/soluciones/{slug}', [PageController::class, 'service'])
    ->where('slug', '[a-z0-9-]+')
    ->name('servicio');

Route::get('/nosotros', [PageController::class, 'nosotros'])->name('nosotros');
Route::get('/tecnologia', [PageController::class, 'tecnologia'])->name('tecnologia');

Route::get('/contacto', [ContactController::class, 'show'])->name('contacto');
Route::post('/contacto', [ContactController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('contacto.store');

// Enlace antiguo del portal → login (si ya inició sesión, lo lleva a su panel)
Route::redirect('/portal-clientes', '/login')->name('portal');

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Portal del cliente  (/portal)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::prefix('portal')->name('portal.')->group(function () {
        Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/operaciones', [PortalController::class, 'operations'])->name('operations');
        Route::get('/operaciones/{operation}', [PortalController::class, 'show'])->name('operations.show');
        Route::get('/documentos/{document}', [PortalController::class, 'download'])->name('documents.download');

        Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile');
        Route::put('/perfil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });

    /*
    |----------------------------------------------------------------------
    | Administración  (/admin)
    |----------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('clientes', Admin\ClientController::class)
            ->parameters(['clientes' => 'client'])
            ->names('clients')
            ->except(['show', 'destroy']);

        Route::resource('operaciones', Admin\OperationController::class)
            ->parameters(['operaciones' => 'operation'])
            ->names('operations')
            ->except(['show']);
        Route::post('/operaciones/{operation}/documentos', [Admin\OperationController::class, 'upload'])->name('operations.upload');
        Route::delete('/documentos/{document}', [Admin\OperationController::class, 'deleteDocument'])->name('documents.destroy');

        Route::get('/mensajes', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::patch('/mensajes/{message}', [Admin\MessageController::class, 'toggle'])->name('messages.toggle');
    });
});
