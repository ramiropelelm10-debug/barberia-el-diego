<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Persona; // Importamos el modelo Persona
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // Importamos DB para las transacciones

class ClienteController extends Controller
{
    /**
     * Obtiene la lista completa de clientes junto con sus datos personales.
     */
    public function index()
    {
        // Carga la relación 'persona' para obtener los detalles adicionales en una sola consulta
        $clientes = User::with('persona')
                        ->where('role', 'client')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return response()->json($clientes, 200);
    }

    /**
     * Registra un nuevo cliente en el sistema.
     * Crea registros en las tablas de 'users' y 'personas' usando una transacción.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20',
        ]);

        // Inicia la transacción para evitar registros huérfanos si ocurre un error
        DB::beginTransaction();

        try {
            // 1. Crea el registro principal del usuario
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'client',
            ]);

            // 2. Crea el registro de datos personales vinculados
            Persona::create([
                'user_id' => $user->id,
                'nombre'  => $request->name,
                'telefono' => $request->telefono,
            ]);

            DB::commit(); // Confirma la persistencia de datos

            return response()->json([
                'mensaje' => 'Cliente registrado con éxito.',
                'cliente' => $user->load('persona')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack(); // Revierte los cambios de la transacción en caso de fallo
            return response()->json([
                'mensaje' => 'Error al registrar cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualiza la información de un cliente.
     * Aplica los cambios tanto en la tabla 'users' como en 'personas'.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'telefono' => 'nullable|string|max:20',
        ]);

        DB::beginTransaction();

        try {
            // 1. Actualiza el nombre y correo del usuario
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // 2. Actualiza o inserta los datos complementarios de la persona
            Persona::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nombre' => $request->name,
                    'telefono' => $request->telefono
                ]
            );

            DB::commit();

            return response()->json([
                'mensaje' => 'Información actualizada correctamente',
                'cliente' => $user->load('persona')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['mensaje' => 'Error al actualizar', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Elimina a un cliente del sistema.
     * Se utiliza eliminación lógica (SoftDeletes) para mantener el historial intacto.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        $user->delete();

        return response()->json(['mensaje' => 'Cliente eliminado del sistema'], 200);
    }
}