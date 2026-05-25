<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas del inventario (Parte B — protegidas individualmente con #[Middleware] en el controlador)
    Route::resource('products', ProductController::class);

    // Rutas de movimientos (Parte C — protegidas con Gate/Policy en el controlador)
    Route::post('/movements', [MovementController::class, 'store'])->name('movements.store');
    Route::post('/movements/{movement}/approve', [MovementController::class, 'approve'])->name('movements.approve');

    // Rutas CRUD de roles (Parte E — acceso restringido a 'gestionar roles' via #[Middleware] en el controlador)
    Route::resource('roles', RoleController::class)->except(['show']);
});

require __DIR__.'/auth.php';
