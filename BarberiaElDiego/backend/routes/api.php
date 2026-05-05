<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServicioController; // ¡Con "io"! 
// 1. CONVOCAMOS AL JUGADOR DEL DASHBOARD AQUÍ:
use App\Http\Controllers\Api\DashboardController; 
// 📅 CONVOCAMOS AL NUEVO JUGADOR DE RESERVAS AQUÍ:
use App\Http\Controllers\Api\ReservaController;
// 👥 CONVOCAMOS AL NUEVO JUGADOR DE CLIENTES AQUÍ:
use App\Http\Controllers\Api\ClienteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Ruta pública para login
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas por Sanctum (Solo para Diego Admin)
Route::middleware('auth:sanctum')->group(function () {
    
    // Ruta para cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // 📊 AÑADIMOS LA RUTA DE TUS ESTADÍSTICAS (El error 404 era por esto)
    Route::get('/dashboard-stats', [DashboardController::class, 'getStats']);
    
    // ♻️ RUTAS DE LA PAPELERA (El VAR)
    // ¡Ojo! Siempre deben ir arriba del apiResource
    Route::get('servicios/papelera', [ServicioController::class, 'papelera']);
    Route::post('servicios/{id}/restaurar', [ServicioController::class, 'restaurar']);
    
    /**
     * ✂️ CRUD de Servicios
     * Esta línea habilita automáticamente: GET, POST, PUT y DELETE
     */
    Route::apiResource('servicios', ServicioController::class);

    // -----------------------------------------------------------
    // 📅 RUTAS PARA LAS RESERVAS (CITAS)
    // -----------------------------------------------------------
    
    // Cambiar estado rápido (Confirmar/Cancelar cita desde el panel)
    Route::patch('reservas/{id}/estado', [ReservaController::class, 'cambiarEstado']);
    
    /**
     * 📖 CRUD completo de Reservas
     * Habilita: GET (listar/mostrar), POST (crear), PUT (editar), DELETE (eliminar)
     */
    Route::apiResource('reservas', ReservaController::class);

    // -----------------------------------------------------------
    // 👥 RUTAS PARA LA CARTERA DE CLIENTES
    // -----------------------------------------------------------
    
    // Para listar todos los clientes en la tabla
    Route::get('/clientes', [ClienteController::class, 'index']);
    
    // ⚽ ¡NUEVA! Para recibir los datos del Modal y guardar al cliente
    Route::post('/clientes', [ClienteController::class, 'store']); 

});