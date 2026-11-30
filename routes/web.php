<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\ActividadController;


Route::get('/', function () {
    return view('home');
});

// ==========================================
// TRASLADOS (TRANSFERS)
// ==========================================
Route::get('/transfers', [TransferController::class, 'index']);
Route::get('/booking/transfer/{id}', [BookingController::class, 'createTransfer']);
Route::post('/booking/transfer/store', [BookingController::class, 'storeTransfer']);

// ==========================================
// ACTIVIDADES (ACTIVITIES)
// ==========================================
// Paso 1: Ver Ciudades
Route::get('/actividades', [ActividadController::class, 'index']);
// Paso 2: Ver Actividades por Ciudad
Route::get('/actividades/ciudad/{id}', [ActividadController::class, 'porCiudad']);
// Paso 3: Ver Detalle de Actividad
Route::get('/actividades/detalle/{id}', [ActividadController::class, 'detalle']);

// Paso 4: Configurar Actividad (Específico)
Route::post('/booking/configurar-actividad', [BookingController::class, 'configurarActividad']);

// ==========================================
// TOURS (EXPEDICIONES)
// ==========================================
// Paso 1: Ver todos los Tours con filtros
Route::get('/tours', [TourController::class, 'index']);
// Paso 2: Ver Detalle de un Tour específico
Route::get('/tours/detalle/{id}', [TourController::class, 'detalle']);
// Paso 3: Configurar Tour (Específico para separar lógica de vistas)
Route::post('/booking/configurar-tour', [TourController::class, 'configurarTour']);

// ==========================================
// PROCESAMIENTO FINAL Y ÉXITO (UNIFICADO)
// ==========================================
// El guardado en DB y el ticket final pueden seguir unificados para no repetir código
Route::post('/booking/procesar-actividad', [BookingController::class, 'storeActividad']);
Route::get('/booking/success/{codigo}', [BookingController::class, 'success']);


// ==========================================
// PORTAL DE CLIENTES
// ==========================================
Route::get('/login', [ClientAuthController::class, 'showLogin']);
Route::post('/login', [ClientAuthController::class, 'login']);
Route::get('/register', [ClientAuthController::class, 'showRegister']);
Route::post('/register', [ClientAuthController::class, 'register']);
Route::get('/logout', [ClientAuthController::class, 'logout']);

Route::get('/mi-cuenta', function () {
    if (!session()->has('cliente_id')) {
        return redirect('/login');
    }
    return "<h1>Bienvenido a tu panel, " . e(session('cliente_nombre')) . "</h1>
            <p>Aquí pronto verás tus reservas.</p>
            <a href='/logout'>Cerrar Sesión</a>";
});

// ==========================================
// ZONA DE ADMINISTRACIÓN
// ==========================================
Route::get('/admin/login', [AuthController::class, 'showLogin']);
Route::post('/admin/login', [AuthController::class, 'login']);
Route::get('/admin/logout', [AuthController::class, 'logout']);
Route::get('/admin/dashboard', [AdminController::class, 'index']);