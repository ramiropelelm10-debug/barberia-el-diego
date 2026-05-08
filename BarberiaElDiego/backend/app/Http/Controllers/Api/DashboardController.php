<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reserva; 
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function getStats()
    {
        try {
            // Verificamos si la tabla existe antes de preguntar, para evitar el error 500
            $ingresosMes = 0;
            if (Schema::hasTable('reservas') && Schema::hasTable('servicios')) {
                $ingresosMes = DB::table('reservas')
                    ->join('servicios', 'reservas.servicio_id', '=', 'servicios.id')
                    ->whereMonth('reservas.created_at', Carbon::now()->month)
                    ->where('reservas.estado', 'completado')
                    ->sum('servicios.precio');
            }

            // 2. Nuevas Reservas (Si no existe la tabla, devolvemos 0)
            $nuevasReservas = Schema::hasTable('reservas') 
                ? Reserva::whereMonth('created_at', Carbon::now()->month)->count() 
                : 0;

            // 3. Nuevos Clientes (DATO REAL de tu tabla users)
            $nuevosClientes = User::where('role', 'client')
                ->whereMonth('created_at', Carbon::now()->month)
                ->count();

            // 4. Tasa de Cancelación
            $tasaCancelacion = 0;
            if (Schema::hasTable('reservas')) {
                $totalReservas = Reserva::count();
                $canceladas = Reserva::where('estado', 'cancelado')->count();
                $tasaCancelacion = $totalReservas > 0 ? round(($canceladas / $totalReservas) * 100, 1) : 0;
            }

            return response()->json([
                'ingresos_mes' => $ingresosMes ?? 0,
                'nuevas_reservas' => $nuevasReservas ?? 0,
                'nuevos_clientes' => $nuevosClientes ?? 0,
                'tasa_cancelacion' => $tasaCancelacion ?? 0
            ], 200);

        } catch (\Exception $e) {
            // Si algo falla, mandamos ceros pero con éxito para que el Dashboard cargue
            return response()->json([
                'ingresos_mes' => 0,
                'nuevas_reservas' => 0,
                'nuevos_clientes' => 0,
                'tasa_cancelacion' => 0,
                'debug_error' => $e->getMessage() // Esto te ayudará a ver qué falta en la consola
            ], 200);
        }
    }
}