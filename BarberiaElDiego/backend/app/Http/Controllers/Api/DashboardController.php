<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reserva; // Asegúrate de que tus modelos se llamen así
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStats()
    {
        // 1. Ingresos del Mes (Sumamos los precios de los servicios de reservas completadas)
        // Si no tienes tabla de ventas, lo calculamos de las reservas pagadas/realizadas
        $ingresosMes = DB::table('reservas')
            ->join('servicios', 'reservas.servicio_id', '=', 'servicios.id')
            ->whereMonth('reservas.created_at', Carbon::now()->month)
            ->where('reservas.estado', 'completado')
            ->sum('servicios.precio');

        // 2. Nuevas Reservas (Totales de este mes)
        $nuevasReservas = Reserva::whereMonth('created_at', Carbon::now()->month)->count();

        // 3. Nuevos Clientes (Usuarios con rol cliente este mes)
        $nuevosClientes = User::where('role', 'client')
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();

        // 4. Tasa de Cancelación
        $totalReservas = Reserva::count();
        $canceladas = Reserva::where('estado', 'cancelado')->count();
        $tasaCancelacion = $totalReservas > 0 ? round(($canceladas / $totalReservas) * 100, 1) : 0;

        return response()->json([
            'ingresos_mes' => $ingresosMes,
            'nuevas_reservas' => $nuevasReservas,
            'nuevos_clientes' => $nuevosClientes,
            'tasa_cancelacion' => $tasaCancelacion
        ]);
    }
}