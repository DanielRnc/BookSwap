<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;
use Illuminate\Support\Facades\Route;

/*
| ZONA PÚBLICA: sin registro
*/
Route::get('/', [InicioController::class, 'inicio'])->name('inicio');
Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar']);
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    // Máximo 5 intentos por minuto para frenar ataques de fuerza bruta
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

/*
| ZONA PRIVADA: hace falta iniciar sesión
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/perfil', [InicioController::class, 'perfil'])->name('perfil');

    Route::resource('libros', LibroController::class)->except(['index', 'show']);

    Route::post('/libros/{libro}/prestamos', [PrestamoController::class, 'store'])->name('prestamos.store');
    Route::resource('prestamos', PrestamoController::class)->only(['show', 'update', 'destroy']);

    Route::post('/libros/{libro}/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
});

// El detalle va al final para que /libros/create no se confunda con /libros/{libro}
Route::get('/libros/{libro}', [LibroController::class, 'show'])->name('libros.show');
