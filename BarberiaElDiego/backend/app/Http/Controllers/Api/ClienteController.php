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
     * 📋 LISTAR TODOS LOS CLIENTES (Con sus datos de Persona)
     */
    public function index()
    {
        // Usamos "with" para traer los datos de la tabla personas de un solo viaje
        $clientes = User::with('persona')
                        ->where('role', 'client')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return response()->json($clientes, 200);
    }

    /**
     * 📝 CREAR UN NUEVO CLIENTE (Doble tabla con Transacción)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20',
        ]);

        // Iniciamos la transacción: "O se guarda todo, o no se guarda nada"
        DB::beginTransaction();

        try {
            // 1. Creamos el Usuario
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'client',
            ]);

            // 2. Creamos la Persona asociada
            Persona::create([
                'user_id' => $user->id,
                'nombre'  => $request->name,
                'telefono' => $request->telefono,
            ]);

            DB::commit(); // Confirmamos los cambios

            return response()->json([
                'mensaje' => '¡Fichaje exitoso! Cliente registrado en ambas tablas.',
                'cliente' => $user->load('persona')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack(); // Si algo falla, deshacemos todo
            return response()->json([
                'mensaje' => 'Error al registrar cliente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✏️ ACTUALIZAR INFORMACIÓN (En ambas tablas)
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
            // 1. Actualizamos el Usuario
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // 2. Actualizamos o creamos la Persona (por si acaso no existía)
            Persona::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nombre' => $request->name,
                    'telefono' => $request->telefono
                ]
            );

            DB::commit();

            return response()->json([
                'mensaje' => 'Datos actualizados en todo el sistema',
                'cliente' => $user->load('persona')
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['mensaje' => 'Error al actualizar', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * 🗑️ ELIMINAR UN CLIENTE (Lógica/Soft Delete)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Al tener el trait SoftDeletes en el modelo, esto será automático
        $user->delete();

        return response()->json(['mensaje' => 'Cliente mandado a la banca (Eliminación Lógica)'], 200);
    }
}