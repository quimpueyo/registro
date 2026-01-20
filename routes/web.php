<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Admin\UserController;

/*
| Rutas para la práctica de login y registro:
| - /register (GET, POST)
| - /login (GET, POST)
| - /logout (POST)
| - /profile (GET, POST) protegido por auth
| - /admin/users (GET) protegido por auth + admin middleware
*/

Route::get('/', function () {
    return view('welcome');
});

// Registro
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {
    // Perfil del usuario (mostrar y actualizar)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Listado de usuarios (solo administradores)
    Route::get('/admin/users', [UserController::class, 'index'])->middleware('admin')->name('admin.users');
});