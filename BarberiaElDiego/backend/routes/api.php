<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServicioController;
use App\Http\Controllers\Api\DashboardController; 
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\BarberoController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\FacturaController; // 🧾 NUEVO FICHAJE: Facturas

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/perfil/update', [AuthController::class, 'updateProfile']);
    Route::get('/user', function (Request $request) { return $request->user(); }); 
    Route::get('/dashboard-stats', [DashboardController::class, 'getStats']);

    Route::get('/public/barberos', [BarberoController::class, 'index']); 
    Route::get('/public/servicios', [ServicioController::class, 'index']); 
    Route::get('/cliente/mis-reservas', [ReservaController::class, 'misReservas']);

    Route::get('/reportes/hoy', [ReporteController::class, 'reporteHoy']);
    Route::get('/reportes/mes', [ReporteController::class, 'reporteMes']);
    Route::post('/reportes/general', [ReporteController::class, 'reporteGeneral']);
    Route::get('/admin/reporte-diario', [ReporteController::class, 'reporteDiario']);
    
    Route::get('servicios/papelera', [ServicioController::class, 'papelera']);
    Route::post('servicios/{id}/restaurar', [ServicioController::class, 'restaurar']);
    Route::apiResource('servicios', ServicioController::class);

    // -----------------------------------------------------------
    // ENDPOINTS ASIGNADOS A LA OPERATIVA DE CITAS Y RESERVAS
    // -----------------------------------------------------------
    
    Route::get('/barbero/mis-citas', [ReservaController::class, 'misCitas']);
    Route::patch('reservas/{id}/estado', [ReservaController::class, 'cambiarEstado']);
    
    // ⚽ Ruta para obtener horas ocupadas
    Route::get('/reservas/ocupadas', [ReservaController::class, 'horasOcupadas']);
    
    Route::apiResource('reservas', ReservaController::class);
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('barberos', BarberoController::class);

    // -----------------------------------------------------------
    // 🧾 ENDPOINTS DE FACTURACIÓN Y RECIBOS (NUEVO)
    // -----------------------------------------------------------
    Route::get('/admin/facturas', [FacturaController::class, 'indexAdmin']);
    Route::get('/client/facturas', [FacturaController::class, 'indexClient']);
    Route::get('/facturas/{id}/pdf', [FacturaController::class, 'descargarPdf']);

});