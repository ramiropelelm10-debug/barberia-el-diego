<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    // 1. LEER: Devuelve todos los servicios a la tabla de Vue
    public function index()
    {
        return response()->json(Servicio::all());
    }

    // 2. CREAR: Guarda un nuevo servicio
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'precio' => 'required|numeric',
            'duracion' => 'required|numeric',
        ]);

        $servicio = Servicio::create($request->all());
        return response()->json($servicio, 201);
    }

    // 3. ACTUALIZAR: Edita un servicio (Botón Lápiz)
    public function update(Request $request, $id)
    {
        $servicio = Servicio::find($id);
        
        if (!$servicio) {
            return response()->json(['message' => 'Servicio no encontrado'], 404);
        }

        $servicio->update($request->all());
        return response()->json($servicio);
    }

    // 4. ELIMINAR: Borra un servicio (Soft Delete)
    public function destroy($id)
    {
        $servicio = Servicio::find($id);
        
        if (!$servicio) {
            return response()->json(['message' => 'Servicio no encontrado'], 404);
        }

        $servicio->delete();
        return response()->json(['message' => '¡Servicio eliminado al ángulo!']);
    }

    // 5. VER PAPELERA: Muestra los eliminados (Suspendidos)
    public function papelera()
    {
        // Trae únicamente los registros que tienen fecha de eliminación
        $eliminados = Servicio::onlyTrashed()->get();
        return response()->json($eliminados);
    }

    // 6. RESTAURAR: Devuelve un servicio a la tabla principal
    public function restaurar($id)
    {
        // Busca en los eliminados y lo restaura
        $servicio = Servicio::withTrashed()->find($id);
        
        if (!$servicio) {
            return response()->json(['message' => 'Servicio no encontrado en la papelera'], 404);
        }

        $servicio->restore();
        return response()->json(['message' => '¡Jugador restaurado a la cancha!']);
    }
}