<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Factura;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * 📋 LISTAR TODAS LAS RESERVAS (Para el panel de Admin)
     */
    public function index()
    {
        // 🛠️ FIX: Agregamos 'barbero' a la lista de relaciones para que Vue pueda leer su nombre
        $reservas = Reserva::with(['user', 'servicio', 'barbero'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        return response()->json($reservas, 200);
    }

    /**
     * 📝 CREAR UNA NUEVA RESERVA
     */
    public function store(Request $request)
    {
        // 🛠️ FIX: Agregamos barbero_id a la validación
        $request->validate([
            'user_id' => 'required',
            'servicio_id' => 'required', 
            'barbero_id' => 'nullable', // Puede ser nulo si eligen "Cualquiera"
            'fecha' => 'required|date',
            'hora' => 'required'
        ]);

        // 🛠️ FIX: Creamos la reserva manualmente para asegurar que el estado inicial siempre sea pendiente
        $reserva = new Reserva();
        $reserva->user_id = $request->user_id;
        $reserva->servicio_id = $request->servicio_id;
        $reserva->barbero_id = $request->barbero_id;
        $reserva->fecha = $request->fecha;
        $reserva->hora = $request->hora;
        $reserva->estado = 'pendiente'; 
        $reserva->save();

        return response()->json([
            'mensaje' => '¡Reserva agendada como un golazo!',
            'reserva' => $reserva
        ], 201);
    }

    /**
     * 🔍 VER UNA RESERVA ESPECÍFICA
     */
    public function show($id)
    {
        $reserva = Reserva::with(['user', 'servicio', 'barbero'])->findOrFail($id);
        return response()->json($reserva, 200);
    }

    /**
     * 🔄 ACTUALIZAR UNA RESERVA COMPLETA
     */
    public function update(Request $request, $id)
    {
        $reserva = Reserva::findOrFail($id);
        
        $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required',
        ]);

        $reserva->update($request->all());

        return response()->json([
            'mensaje' => 'Reserva actualizada correctamente',
            'reserva' => $reserva
        ], 200);
    }

    /**
     * 🚥 CAMBIAR ESTADO RÁPIDO (Aprobar/Cancelar/Completar)
     */
  /**
     * 🚥 CAMBIAR ESTADO RÁPIDO Y GENERAR FACTURA AUTOMÁTICA
     */
    public function cambiarEstado(Request $request, $id)
    {
        // 1. Buscamos la reserva y traemos los datos de su servicio (para saber el precio)
        $reserva = Reserva::with('servicio')->findOrFail($id);
        
        $request->validate([
            'estado' => 'required|in:pendiente,confirmada,cancelada,completada'
        ]);

        // 2. LA MAGIA: Si el nuevo estado es "completada" y antes NO lo era...
        if ($request->estado === 'completada' && $reserva->estado !== 'completada') {
            
            // Creamos la factura automáticamente leyendo el precio del servicio
            Factura::create([
                'reserva_id' => $reserva->id,
                'monto_total' => $reserva->servicio->precio, // Saca el precio (Ej: 100.00)
                'fecha_emision' => now(), // Registra el momento exacto
            ]);
        }

        // 3. Actualizamos el estado de la reserva
        $reserva->estado = $request->estado;
        $reserva->save();

        return response()->json([
            'mensaje' => '¡Estado actualizado y proceso registrado!',
            'reserva' => $reserva
        ], 200);
    }

    /**
     * 🗑️ ELIMINAR RESERVA
     */
    public function destroy($id)
    {
        $reserva = Reserva::findOrFail($id);
        $reserva->delete();

        return response()->json(['mensaje' => 'Reserva eliminada del torneo'], 200);
    }
}