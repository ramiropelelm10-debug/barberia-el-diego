<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\User; 
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    /**
     * 📊 ESTADÍSTICAS PARA EL DASHBOARD PRINCIPAL
     */
    public function dashboardStats()
    {
        $mesActual = Carbon::now()->month;
        $anioActual = Carbon::now()->year;

        $nuevasReservas = Reserva::whereMonth('created_at', $mesActual)
                                 ->whereYear('created_at', $anioActual)
                                 ->count();

        $nuevosClientes = User::whereMonth('created_at', $mesActual)
                              ->whereYear('created_at', $anioActual)
                              ->count();

        $totalReservasMes = $nuevasReservas > 0 ? $nuevasReservas : 1; 
        
        $canceladasMes = Reserva::whereMonth('created_at', $mesActual)
                                ->whereYear('created_at', $anioActual)
                                ->where('estado', 'cancelada')
                                ->count();
                                
        $tasaCancelaciones = round(($canceladasMes / $totalReservasMes) * 100, 1);

        // Ingresos: Sumamos directamente desde las reservas
        $ingresosMes = 0; // Se calculará de las reservas completadas

        return response()->json([
            'ingresos_mes' => $ingresosMes,
            'nuevas_reservas' => $nuevasReservas,
            'nuevos_clientes' => $nuevosClientes,
            'tasa_cancelaciones' => $tasaCancelaciones
        ], 200);
    }

    /**
     * 🔎 BUSCADOR DE REPORTES (AHORA BASADO EN RESERVAS)
     */
    public function reporteGeneral(Request $request)
    {
        try {
            $inicio = $request->inicio;
            $fin = $request->fin;

            if (!$inicio || !$fin) {
                $inicio = Carbon::now()->startOfMonth()->toDateString();
                $fin = Carbon::now()->endOfMonth()->toDateString();
            }

            // Buscamos directamente en la tabla de Reservas (Citas)
            $reservas = Reserva::with(['user', 'barbero', 'servicio'])
                        ->whereDate('created_at', '>=', $inicio)
                        ->whereDate('created_at', '<=', $fin)
                        ->orderBy('created_at', 'desc')
                        ->get();

            // Calculamos el dinero (Si tu tabla servicio tiene precio, o si la reserva tiene total)
            $total = 0;
            foreach($reservas as $res) {
                // Saca el dinero del servicio, o pon 0 si no hay precio registrado aún
                $monto = $res->total ?? ($res->servicio ? $res->servicio->precio : 0);
                $total += (float)$monto;
                // Le inyectamos el monto a la fila para que Vue lo lea fácil
                $res->monto_cobrado = $monto; 
            }

            return response()->json([
                'facturas' => $reservas,
                'total' => $total
            ], 200);

        } catch (\Exception $e) {
            // 🚨 Si PostgreSQL se enoja, mandamos el error exacto a Vue
            return response()->json(['mensaje_error' => $e->getMessage()], 500);
        }
    }
}