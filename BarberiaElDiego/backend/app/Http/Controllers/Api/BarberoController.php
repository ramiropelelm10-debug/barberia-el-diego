<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class BarberoController extends Controller
{
    public function index()
    {
        // Traemos a los barberos
        $barberos = User::with('persona')
                        ->where('role', 'barber')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return response()->json($barberos, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:100', // Validamos la especialidad
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'barber', // ⚽ Forzamos el rol a barbero
                'specialty' => $request->specialty, // Guardamos la especialidad
            ]);

            Persona::create([
                'user_id' => $user->id,
                'nombre'  => $request->name,
                'telefono' => $request->telefono,
            ]);

            DB::commit();

            return response()->json(['mensaje' => 'Barbero fichado exitosamente.', 'barbero' => $user->load('persona')], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['mensaje' => 'Error al registrar', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'telefono' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();

        try {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'specialty' => $request->specialty,
            ]);

            Persona::updateOrCreate(
                ['user_id' => $user->id],
                ['nombre' => $request->name, 'telefono' => $request->telefono]
            );

            DB::commit();

            return response()->json(['mensaje' => 'Datos del barbero actualizados.', 'barbero' => $user->load('persona')], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['mensaje' => 'Error al actualizar', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete(); // Soft delete mágico

        return response()->json(['mensaje' => 'Barbero eliminado lógicamente'], 200);
    }
}