<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServicioController; // ¡Con "io"! 
// 1. CONVOCAMOS AL JUGADOR DEL DASHBOARD AQUÍ:
use App\Http\Controllers\Api\DashboardController; 
// 📅 CONVOCAMOS AL NUEVO JUGADOR DE RESERVAS AQUÍ:
use App\Http\Controllers\Api\ReservaController;
// 👥 CONVOCAMOS AL NUEVO JUGADOR DE CLIENTES AQUÍ:
use App\Http\Controllers\Api\ClienteController;
// barbers 💈 CONVOCAMOS AL NUEVO JUGADOR DE BARBEROS AQUÍ:
use App\Http\Controllers\Api\BarberoController;
// 📈 CONVOCAMOS AL NUEVO ESPECIALISTA EN CONTABILIDAD Y REPORTES:
use App\Http\Controllers\Api\ReporteController;

use Illuminate\Http\Request;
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

    // 👤 GESTIÓN DE PERFIL Y DATOS DE USUARIO
    Route::put('/perfil/update', [AuthController::class, 'updateProfile']);
    Route::get('/user', function (Request $request) { return $request->user(); }); // Para cargar datos iniciales
    
    // 📊 AÑADIMOS LA RUTA DE TUS ESTADÍSTICAS (El error 404 era por esto)
    Route::get('/dashboard-stats', [DashboardController::class, 'getStats']);

    // ==========================================
    // 🏟️ RUTAS EXCLUSIVAS PARA EL FLUJO DEL CLIENTE
    // ==========================================
    // Para que el cliente elija en el formulario de reserva:
    Route::get('/public/barberos', [BarberoController::class, 'index']); // Para elegir barbero
    Route::get('/public/servicios', [ServicioController::class, 'index']); // Para elegir servicio
    
    // Para que el cliente vea su historial en su panel:
    Route::get('/cliente/mis-reservas', [ReservaController::class, 'misReservas']); // Ver sus propios turnos

    // ==========================================
    // 💰 RUTAS DE REPORTES Y CIERRE DE CAJA (La Contabilidad)
    // ==========================================
    Route::get('/reportes/hoy', [ReporteController::class, 'reporteHoy']);
    Route::get('/reportes/mes', [ReporteController::class, 'reporteMes']);
    
    // 🔍 NUEVA RUTA: Buscador por rango de fechas para el módulo de Reportes
    Route::post('/reportes/general', [ReporteController::class, 'reporteGeneral']);
    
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
    
    // 🚩 NUEVA RUTA: El barbero consulta su propia agenda de hoy
    Route::get('/barbero/mis-citas', [ReservaController::class, 'misCitas']);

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
    
    /**
     * 👑 CRUD Completo de Clientes
     * Con esta línea mágica, Laravel habilita automáticamente:
     * - GET /clientes (Listar)
     * - POST /clientes (Crear)
     * - PUT /clientes/{id} (Editar)
     * - DELETE /clientes/{id} (Eliminar)
     */
    Route::apiResource('clientes', ClienteController::class);

    // -----------------------------------------------------------
    // 💈 RUTAS PARA LA NÓMINA DE BARBEROS
    // -----------------------------------------------------------
    
    /**
     * ✂️ CRUD Completo de Barberos
     * Igual que los clientes, habilita todo el CRUD en una sola línea.
     */
    Route::apiResource('barberos', BarberoController::class);

});