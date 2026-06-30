<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerroController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistema Kanuto Guardería Canina
|--------------------------------------------------------------------------
*/

/**
 * 🔒 MÓDULO DE AUTENTICACIÓN
 */
// Redirecciona la raíz del proyecto directamente al login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas del formulario de inicio de sesión
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proceder');

// Ruta especial para el ingreso rápido como Invitado (Sustentación SENA)
Route::get('/invitado', [AuthController::class, 'loginInvitado'])->name('login.invitado');

// Rutas del formulario de registro seguro
Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
Route::post('/registro', [AuthController::class, 'registro'])->name('registro.proceder');

// 🔑 RUTAS DE RECUPERACIÓN DE CONTRASEÑA (Para la demo del SENA)
Route::get('/recuperar-password', [AuthController::class, 'showRecuperar'])->name('password.request');
Route::post('/recuperar-password', [AuthController::class, 'recuperar'])->name('password.update');

// Ruta para cerrar sesión de forma segura
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/**
 * 👑 MÓDULO ADMINISTRADOR (Panel de Ian)
 */
Route::get('/admin/dashboard', function () {
    // Para la sustentación, recuperamos los perros registrados en la sesión
    $perros = session()->get('perros_sistema', []);
    
    // Cargamos la vista para el Administrador Ian
    return view('registrar_perro', compact('perros'));
})->name('admin.dashboard');


/**
 * 🐾 MÓDULO CLIENTE / MASCOTAS (Registro de perros con fotos)
 */
Route::get('/perros', [PerroController::class, 'index'])->name('perros.index');
Route::post('/perros/guardar', [PerroController::class, 'store'])->name('perros.store');