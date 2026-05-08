<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Factura;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservaController extends Controller
{
    /**
     * 📋 LISTAR TODAS LAS RESERVAS (Para el panel de Admin)
     */
    public function index()
    {
        $reservas = Reserva::with(['user', 'servicio', 'barbero'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        return response()->json($reservas, 200);
    }

    /**
     * ✂️ AGENDA PERSONAL DEL BARBERO
     */
    public function misCitas(Request $request)
    {
        $barberoId = $request->user()->id;

        $citas = Reserva::with(['user', 'servicio'])
            ->where('barbero_id', $barberoId)
            ->whereDate('fecha', Carbon::today())
            ->orderBy('hora', 'asc')
            ->get(); 

        return response()->json($citas, 200);
    }

    /**
     * 🏟️ HISTORIAL DEL CLIENTE
     */
    public function misReservas(Request $request)
    {
        $clienteId = $request->user()->id;

        $reservas = Reserva::with(['servicio', 'barbero'])
            ->where('user_id', $clienteId)
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        return response()->json($reservas, 200);
    }

    /**
     * 📝 CREAR UNA NUEVA RESERVA (El Cliente pide turno)
     */
    public function store(Request $request)
    {
        $request->validate([
            'servicio_id' => 'required|exists:servicios,id', 
            'barbero_id'  => 'required|exists:users,id', 
            'fecha'       => 'required|date',
            'hora'        => 'required',
            'notas_cliente'   => 'nullable|string',
            'foto_referencia' => 'nullable|string' 
        ]);

        $reserva = new Reserva();
        $reserva->user_id = $request->user()->id; // Seguridad: Sacamos el ID del Token
        $reserva->servicio_id = $request->servicio_id;
        $reserva->barbero_id = $request->barbero_id;
        $reserva->fecha = $request->fecha;
        $reserva->hora = $request->hora;
        $reserva->notas_cliente = $request->notas_cliente;
        $reserva->foto_referencia = $request->foto_referencia;
        $reserva->estado = 'pendiente'; 
        $reserva->save();

        return response()->json([
            'mensaje' => '¡Reserva agendada como un golazo!',
            'reserva' => $reserva->load(['servicio', 'barbero'])
        ], 201);
    }

    /**
     * 🚥 CAMBIAR ESTADO RÁPIDO Y GENERAR FACTURA
     */
    public function cambiarEstado(Request $request, $id)
    {
        $reserva = Reserva::with('servicio')->findOrFail($id);
        $request->validate(['estado' => 'required|in:pendiente,confirmada,cancelada,completada']);

        if ($request->estado === 'completada' && $reserva->estado !== 'completada') {
            Factura::create([
                'reserva_id' => $reserva->id,
                'monto_total' => $reserva->servicio->precio, 
                'fecha_emision' => now(), 
            ]);
        }

        $reserva->estado = $request->estado;
        $reserva->save();

        return response()->json(['mensaje' => 'Estado actualizado', 'reserva' => $reserva], 200);
    }

    /**
     * 🚫 CANCELACIÓN POR PARTE DEL CLIENTE
     */
    public function cancelarPropiaReserva(Request $request, $id)
    {
        $clienteId = $request->user()->id;
        $reserva = Reserva::where('id', $id)->where('user_id', $clienteId)->firstOrFail();

        if ($reserva->estado !== 'pendiente') {
            return response()->json(['mensaje' => 'No puedes cancelar una cita confirmada.'], 403);
        }

        $reserva->estado = 'cancelada';
        $reserva->save();

        return response()->json(['mensaje' => 'Tu reserva ha sido cancelada.'], 200);
    }

    /**
     * 🗑️ ELIMINAR RESERVA
     */
    public function destroy($id)
    {
        $reserva = Reserva::findOrFail($id);
        $reserva->delete();
        return response()->json(['mensaje' => 'Reserva eliminada'], 200);
    }
}