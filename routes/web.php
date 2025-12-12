<?php
// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// --- Vistas Públicas ---
Route::view('/index', 'index')->name('home');
Route::view('/acerca_de', 'acerca_de')->name('acerca-de');

// --- Autenticación (Públicas) ---
// Login
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);

// Registro
Route::get('registro', [RegisterController::class, 'showRegistrationForm'])->name('registro');
Route::post('registro', [RegisterController::class, 'register']);

// --- Rutas Protegidas (Requieren autenticación) ---
Route::middleware('auth')->group(function () {
    // Redirección principal después de iniciar sesión
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/crear_salida', 'crear_salida')->name('crear.salida');

    // Logout
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});