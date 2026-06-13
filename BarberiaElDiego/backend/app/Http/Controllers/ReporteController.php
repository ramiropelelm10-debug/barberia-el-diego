<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function reporteDiario(Request $request)
    {
        // 1. Recibimos la fecha del calendario (o usamos hoy)
        $fecha = $request->query('fecha', Carbon::today()->toDateString());

        // 2. Buscamos todas las reservas de ese día
        $reservas = Reserva::with(['servicio', 'barbero'])
                           ->whereDate('fecha', $fecha)
                           ->get();

        $ingresoTotal = 0;
        $barberosCount = [];
        $serviciosCount = [];

        // 3. Cálculos
        foreach ($reservas as $reserva) {
            $precio = $reserva->servicio->precio ?? 0;
            $ingresoTotal += $precio;

            $barberoNombre = $reserva->barbero->name ?? 'Desconocido';
            $barberosCount[$barberoNombre] = ($barberosCount[$barberoNombre] ?? 0) + 1;

            $servicioNombre = $reserva->servicio->nombre ?? 'Desconocido';
            $serviciosCount[$servicioNombre] = ($serviciosCount[$servicioNombre] ?? 0) + 1;
        }

        arsort($barberosCount);
        arsort($serviciosCount);

        // 4. Mandamos el reporte al Frontend
        return response()->json([
            'fecha' => $fecha,
            'ingreso_total' => $ingresoTotal,
            'cortes_realizados' => $reservas->count(),
            'barbero_mvp' => count($barberosCount) > 0 ? array_key_first($barberosCount) : '-',
            'mvp_cortes' => count($barberosCount) > 0 ? reset($barberosCount) : 0,
            'servicio_top' => count($serviciosCount) > 0 ? array_key_first($serviciosCount) : '-',
            'top_cantidad' => count($serviciosCount) > 0 ? reset($serviciosCount) : 0,
        ]);
    }
}   