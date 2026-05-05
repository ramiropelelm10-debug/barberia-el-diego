<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * 📋 LISTAR TODAS LAS RESERVAS (Para el panel de Admin)
     */
    public function index()
    {
        // El "with" es la magia de la API REST: trae los datos del cliente y del servicio
        $reservas = Reserva::with(['user', 'servicio'])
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
        // Validamos la jugada antes de que entre a la base de datos
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'servicio_id' => 'required|exists:services,id', // Validamos contra tu tabla 'services'
            'fecha' => 'required|date',
            'hora' => 'required',
            'estado' => 'nullable|string',
            'notas' => 'nullable|string'
        ]);

        $reserva = Reserva::create($request->all());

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
        $reserva = Reserva::with(['user', 'servicio'])->findOrFail($id);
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
            // Puedes agregar más validaciones aquí
        ]);

        $reserva->update($request->all());

        return response()->json([
            'mensaje' => 'Reserva actualizada correctamente',
            'reserva' => $reserva
        ], 200);
    }

    /**
     * 🚥 CAMBIAR ESTADO RÁPIDO (Aprobar/Cancelar)
     * Muy útil para el botón rápido del dashboard de administrador
     */
    public function cambiarEstado(Request $request, $id)
    {
        $reserva = Reserva::findOrFail($id);
        
        $request->validate([
            'estado' => 'required|in:pendiente,confirmada,cancelada,completada'
        ]);

        $reserva->estado = $request->estado;
        $reserva->save();

        return response()->json([
            'mensaje' => '¡El estado del partido ha cambiado!',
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