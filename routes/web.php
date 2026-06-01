<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PrendaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PerfilController;

// ─── RUTAS PÚBLICAS ───────────────────────────────────────────
Route::get('/', fn() => redirect('/login'));

Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── RUTAS PARA CUALQUIER USUARIO AUTENTICADO ─────────────────
Route::middleware('autenticado')->group(function () {
    Route::get('/perfil',            [PerfilController::class, 'edit']);
    Route::post('/perfil/nombre',    [PerfilController::class, 'updateNombre']);
    Route::post('/perfil/password',  [PerfilController::class, 'updatePassword']);
});

// ─── RUTAS SOLO ADMINISTRADOR ─────────────────────────────────
Route::middleware(['autenticado', 'solo.admin'])->prefix('admin')->group(function () {
    Route::resource('categorias', CategoriaController::class);
    Route::resource('prendas',    PrendaController::class);
});

// ─── RUTAS SOLO USUARIO NORMAL ────────────────────────────────
Route::middleware(['autenticado', 'solo.usuario'])->group(function () {

    // Catálogo
    Route::get('/catalogo', function () {
        return view('usuario.catalogo', [
            'prendas'    => \App\Models\Prenda::with('categoria')->get(),
            'categorias' => \App\Models\Categoria::all(),
        ]);
    });

    // Carrito
    Route::get('/carrito',                      [CarritoController::class, 'index']);
    Route::post('/carrito/{prenda}',            [CarritoController::class, 'agregar']);
    Route::post('/carrito/actualizar/{id}',     [CarritoController::class, 'actualizar']);
    Route::delete('/carrito/{id}',              [CarritoController::class, 'eliminar']);
    Route::post('/carrito/vaciar',              [CarritoController::class, 'vaciar']);

});