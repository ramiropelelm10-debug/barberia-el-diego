<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Factura;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStats()
    {
        $mesActual = Carbon::now()->month;
        $anioActual = Carbon::now()->year;

        // 💰 1. INGRESOS DEL MES (Suma todas las facturas generadas al completar cortes)
        $ingresosMes = Factura::whereMonth('fecha_emision', $mesActual)
                              ->whereYear('fecha_emision', $anioActual)
                              ->sum('monto_total');

        // 📅 2. NUEVAS RESERVAS
        $reservasMes = Reserva::whereMonth('created_at', $mesActual)
                              ->whereYear('created_at', $anioActual)
                              ->count();

        // 👥 3. NUEVOS CLIENTES (Usuarios creados este mes)
        $nuevosClientes = User::whereMonth('created_at', $mesActual)
                              ->whereYear('created_at', $anioActual)
                              ->count();

        // 📉 4. TASA DE CANCELACIONES
        $totalReservasMes = Reserva::whereMonth('fecha', $mesActual)->count();
        $canceladasMes = Reserva::whereMonth('fecha', $mesActual)->where('estado', 'cancelada')->count();
        $tasaCancelaciones = $totalReservasMes > 0 ? round(($canceladasMes / $totalReservasMes) * 100, 1) : 0;

        // 📈 5. RENDIMIENTO SEMANAL (Dinero ganado en los últimos 7 días)
        $rendimientoSemanal = [
            'labels' => [],
            'data' => []
        ];
        
        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i);
            $totalDia = Factura::whereDate('fecha_emision', $fecha)->sum('monto_total');
            
            $rendimientoSemanal['labels'][] = $fecha->locale('es')->isoFormat('ddd D'); // Ej: "lun 4"
            $rendimientoSemanal['data'][] = $totalDia;
        }

        // ⭐ 6. SERVICIO ESTRELLA (El corte más vendido)
        $serviciosTop = Reserva::with('servicio')
            ->select('servicio_id', DB::raw('count(*) as total'))
            ->where('estado', 'completada')
            ->whereMonth('fecha', $mesActual)
            ->groupBy('servicio_id')
            ->orderByDesc('total')
            ->take(3) // Tomamos los 3 mejores para la gráfica circular
            ->get();

        $graficaServicios = [
            'labels' => [],
            'data' => []
        ];

        $nombreServicioEstrella = 'Aún no hay datos';

        foreach ($serviciosTop as $index => $st) {
            if ($st->servicio) {
                if ($index === 0) $nombreServicioEstrella = $st->servicio->nombre;
                $graficaServicios['labels'][] = $st->servicio->nombre;
                $graficaServicios['data'][] = $st->total;
            }
        }

        return response()->json([
            'ingresos_mes' => $ingresosMes,
            'reservas_mes' => $reservasMes,
            'nuevos_clientes' => $nuevosClientes,
            'tasa_cancelaciones' => $tasaCancelaciones,
            'rendimiento_semanal' => $rendimientoSemanal,
            'grafica_servicios' => $graficaServicios,
            'servicio_estrella' => $nombreServicioEstrella
        ], 200);
    }
}