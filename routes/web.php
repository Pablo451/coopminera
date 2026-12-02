<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\AuthController;

// --- RUTAS PÚBLICAS (Cualquier visitante puede ver la web y postularse) ---
Route::get('/', function () {
    return view('welcome');
});
Route::post('/solicitud/enviar', [SolicitudController::class, 'store'])->name('solicitudes.store');

// --- RUTAS DE AUTENTICACIÓN (LOGIN) ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RUTAS PROTEGIDAS DEL ADMINISTRADOR (Con llave bien abierta en la línea 19) ---
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [SolicitudController::class, 'index'])->name('admin.dashboard');
    
    // Rutas para Modificar y Eliminar postulantes de forma segura
    Route::get('/admin/solicitud/{id}/editar', [SolicitudController::class, 'edit'])->name('solicitudes.edit');
    Route::put('/admin/solicitud/{id}', [SolicitudController::class, 'update'])->name('solicitudes.update');
    Route::delete('/admin/solicitud/{id}', [SolicitudController::class, 'destroy'])->name('solicitudes.destroy');
});
