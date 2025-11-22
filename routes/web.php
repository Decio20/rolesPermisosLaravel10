<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IntermedioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí registramos todas las rutas de la aplicación.
| Están organizadas según los roles definidos con Spatie.
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

require __DIR__.'/auth.php';

// Panel general (acceso de todos los roles autenticados)
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Solo ADMINISTRADORES
// Panel admin por permisos
Route::middleware(['auth', 'permission:ver_panel_admin'])
    ->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    });

// Gestionar usuarios
Route::middleware(['auth', 'permission:ver_panel_admin_usuarios'])
    ->group(function () {
        Route::get('/admin/usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios');
        Route::put('/admin/usuarios/{id}', [AdminController::class, 'updateRole'])->name('admin.updateRole');
    });

// Roles y permisos
Route::middleware(['auth', 'permission:ver_roles_permisos'])
    ->group(function () {
        Route::get('/admin/roles', [AdminController::class, 'roles'])->name('admin.roles.index');
        Route::put('/admin/roles/{id}', [AdminController::class, 'updateRolePermissions'])->name('admin.roles.update');
    });


// Solo ADMIN o INTERMEDIO, pero además con permiso ver_prueba01 para la ruta específica
Route::middleware(['auth', 'permission:ver_panel_intermedio'])
    ->group(function () {
        Route::get('/intermedio', [IntermedioController::class, 'index'])->name('intermedio.dashboard');
    });

Route::middleware(['auth', 'permission:ver_prueba01'])
    ->group(function () {
        Route::get('/intermedio/prueba01', [IntermedioController::class, 'entrarPrueba01']);
    });



// Para el usuario NORMAL
Route::middleware(['auth', 'permission:ver_panel_usuario'])
    ->group(function () {
        Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');
    });

Route::middleware(['auth', 'permission:ver_prueba02'])
    ->group(function () {
        Route::get('/user/prueba02', [UserController::class, 'entrarPrueba02']);
    });

