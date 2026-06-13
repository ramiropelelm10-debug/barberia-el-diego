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
            // ⚽ EL VAR APLICADO: A prueba de zonas horarias. 
            // Trae TODAS las pendientes/confirmadas sin importar el día, 
            // y las completadas/canceladas desde ayer en adelante.
            ->where(function ($query) {
                $query->whereIn('estado', ['pendiente', 'confirmada'])
                      ->orWhereDate('fecha', '>=', Carbon::yesterday());
            })
            ->orderBy('fecha', 'asc') // Ordena por día primero
            ->orderBy('hora', 'asc')  // Luego por hora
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
     * 📝 CREAR UNA NUEVA RESERVA (El Cliente pide turno con foto opcional)
     */
    public function store(Request $request)
    {
        // 🚨 Validación: Acepta archivos de imagen reales y apunta a "services"
        $request->validate([
            'servicio_id'     => 'required|exists:services,id',
            'barbero_id'      => 'required|exists:users,id', 
            'fecha'           => 'required|date',
            'hora'            => 'required|date_format:H:i:s',
            'notas_cliente'   => 'nullable|string',
            'foto_referencia' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120' // Máximo 5MB
        ]);

        $horaParts = explode(':', $request->hora);
        
        // 1. Validar que la hora sea exacta
        if (isset($horaParts[1]) && $horaParts[1] !== '00') {
            return response()->json([
                'mensaje' => 'Solo se permiten reservas en horas exactas (ej: 09:00, 10:00, etc.).'
            ], 422);
        }

        // 2. Validar horario de trabajo (9:00 AM - 10:00 PM)
        $horaInt = (int)$horaParts[0];
        if ($horaInt < 9 || $horaInt > 22) {
            return response()->json([
                'mensaje' => 'Los horarios de la barbería son de 09:00 AM a 10:00 PM.'
            ], 422);
        }

        // 3. Verificar disponibilidad del barbero
        $horaBusqueda = sprintf('%02d:00:00', $horaInt);

        $existeReserva = Reserva::where('barbero_id', $request->barbero_id)
            ->where('fecha', $request->fecha)
            ->where('hora', $horaBusqueda)
            ->where('estado', '!=', 'cancelada') // Ignoramos si había una reserva pero se canceló
            ->exists();

        if ($existeReserva) {
            return response()->json([
                'mensaje' => 'El barbero ya tiene un partido a esa hora. Por favor elige otro horario.'
            ], 422);
        }

        // 📸 GUARDAR LA FOTO EN EL SERVIDOR (Si el cliente envió una)
        $rutaFoto = null;
        if ($request->hasFile('foto_referencia')) {
            // Se guardará en la carpeta: storage/app/public/referencias_cortes
            $rutaFoto = $request->file('foto_referencia')->store('referencias_cortes', 'public');
        }

        // ⚽ ¡Vía libre! Guardar la reserva en la Base de Datos
        $reserva = new Reserva();
        $reserva->user_id = $request->user()->id; 
        $reserva->servicio_id = $request->servicio_id;
        $reserva->barbero_id = $request->barbero_id;
        $reserva->fecha = $request->fecha;
        $reserva->hora = $horaBusqueda;
        $reserva->notas_cliente = $request->notas_cliente;
        $reserva->foto_referencia = $rutaFoto; // Guardamos la ruta de la imagen
        $reserva->estado = 'pendiente'; 
        $reserva->save();

        return response()->json([
            'mensaje' => '¡Reserva agendada como un golazo!',
            'reserva' => $reserva->load(['servicio', 'barbero'])
        ], 201);
    }

    /**
     * 🚥 CAMBIAR ESTADO RÁPIDO Y GENERAR FACTURA (Lo usa el Barbero o el Admin)
     */
    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|string|in:pendiente,confirmada,completada,cancelada'
        ]);

        // Buscamos la reserva con sus datos
        $reserva = Reserva::with(['servicio', 'user'])->findOrFail($id);
        
        // Actualizamos el estado de la reserva
        $reserva->estado = $request->estado;
        $reserva->save();

        // 🧾 LA MAGIA DE LA FACTURACIÓN AUTOMÁTICA
        // Si el barbero le da a "Completar y Cobrar", generamos la factura oficial
        if ($request->estado === 'completada') {
            
            // Verificamos que no tenga factura ya creada para no duplicar tickets
            $facturaExistente = Factura::where('reserva_id', $reserva->id)->first();
            
            if (!$facturaExistente) {
                Factura::create([
                    'user_id'      => $reserva->user_id,
                    'reserva_id'   => $reserva->id,
                    'nro_factura'  => str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT), // Genera un número como 004512
                    'nit_ci'       => $reserva->user->phone ?? 'S/N', // Usamos el teléfono del cliente como NIT por ahora
                    'razon_social' => $reserva->user->name,
                    'total'        => $reserva->servicio->precio,
                ]);
            }
        }

        return response()->json([
            'mensaje' => 'Estado actualizado y operación registrada con éxito.',
            'reserva' => $reserva
        ], 200);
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

    /**
     * 🔍 OBTENER HORAS OCUPADAS DE UN BARBERO EN UNA FECHA
     * Esto alimenta el Dropdown de Vue para pintar las horas de rojo en el panel del cliente.
     */
    public function horasOcupadas(Request $request)
    {
        $request->validate([
            'barbero_id' => 'required|exists:users,id',
            'fecha' => 'required|date'
        ]);

        $ocupadas = Reserva::where('barbero_id', $request->barbero_id)
            ->where('fecha', $request->fecha)
            ->where('estado', '!=', 'cancelada')
            ->pluck('hora')
            ->map(function($hora) {
                return substr($hora, 0, 5); // Convierte "09:00:00" a "09:00"
            });

        return response()->json($ocupadas, 200);
    }
}