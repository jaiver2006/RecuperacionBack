<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\EjemplarController;
use App\Http\Controllers\EjemplarUsuarioController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('usuarios', [UsuarioController::class, 'index'])->name('api.v1.usuarios.index');
Route::post('usuarios', [UsuarioController::class, 'store'])->name('api.v1.usuarios.store');
Route::get('usuarios/{usuario}', [UsuarioController::class, 'show'])->name('api.v1.usuarios.show');
Route::put('usuarios/{usuario}', [UsuarioController::class, 'update'])->name('api.v1.usuarios.update');
Route::delete('usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('api.v1.usuarios.destroy');

Route::get('libros', [LibroController::class, 'index'])->name('api.v1.libros.index');
Route::post('libros', [LibroController::class, 'store'])->name('api.v1.libros.store');
Route::get('libros/{libro}', [LibroController::class, 'show'])->name('api.v1.libros.show');
Route::put('libros/{libro}', [LibroController::class, 'update'])->name('api.v1.libros.update');
Route::delete('libros/{libro}', [LibroController::class, 'destroy'])->name('api.v1.libros.destroy');

Route::get('ejemplares', [EjemplarController::class, 'index'])->name('api.v1.ejemplares.index');
Route::post('ejemplares', [EjemplarController::class, 'store'])->name('api.v1.ejemplares.store');
Route::get('ejemplares/{ejemplar}', [EjemplarController::class, 'show'])->name('api.v1.ejemplares.show');
Route::put('ejemplares/{ejemplar}', [EjemplarController::class, 'update'])->name('api.v1.ejemplares.update');
Route::delete('ejemplares/{ejemplar}', [EjemplarController::class, 'destroy'])->name('api.v1.ejemplares.destroy');

Route::get('ejemplar-usuarios', [EjemplarUsuarioController::class, 'index'])->name('api.v1.ejemplar-usuarios.index');
Route::post('ejemplar-usuarios', [EjemplarUsuarioController::class, 'store'])->name('api.v1.ejemplar-usuarios.store');
Route::get('ejemplar-usuarios/{ejemplarUsuario}', [EjemplarUsuarioController::class, 'show'])->name('api.v1.ejemplar-usuarios.show');
Route::put('ejemplar-usuarios/{ejemplarUsuario}', [EjemplarUsuarioController::class, 'update'])->name('api.v1.ejemplar-usuarios.update');
Route::delete('ejemplar-usuarios/{ejemplarUsuario}', [EjemplarUsuarioController::class, 'destroy'])->name('api.v1.ejemplar-usuarios.destroy');
