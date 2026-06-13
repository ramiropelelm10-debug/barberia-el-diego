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
     * Calcula y retorna las métricas principales para el panel de administración.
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

        // Variable reservada para calcular los ingresos a partir de reservas completadas
        $ingresosMes = 0; 

        return response()->json([
            'ingresos_mes' => $ingresosMes,
            'nuevas_reservas' => $nuevasReservas,
            'nuevos_clientes' => $nuevosClientes,
            'tasa_cancelaciones' => $tasaCancelaciones
        ], 200);
    }

    /**
     * Genera un reporte detallado basado en las reservas dentro de un rango de fechas.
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

            // Consulta la tabla de reservas y carga las relaciones vinculadas
            $reservas = Reserva::with(['user', 'barbero', 'servicio'])
                        ->whereDate('created_at', '>=', $inicio)
                        ->whereDate('created_at', '<=', $fin)
                        ->orderBy('created_at', 'desc')
                        ->get();

            // Calcula el monto total recaudado iterando sobre los resultados
            $total = 0;
            foreach($reservas as $res) {
                // Asigna el precio del servicio relacionado, predeterminando 0 si no existe
                $monto = $res->total ?? ($res->servicio ? $res->servicio->precio : 0);
                $total += (float)$monto;
                // Inyecta el monto final en la respuesta para facilitar la lectura en el frontend
                $res->monto_cobrado = $monto; 
            }

            return response()->json([
                'facturas' => $reservas,
                'total' => $total
            ], 200);

        } catch (\Exception $e) {
            // Captura las excepciones de base de datos y retorna el error al cliente
            return response()->json(['mensaje_error' => $e->getMessage()], 500);
        }
    }
}