<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClienteController extends Controller
{
    /**
     * 📋 LISTAR TODOS LOS CLIENTES
     */
    public function index()
    {
        $clientes = User::where('role', 'client')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return response()->json($clientes, 200);
    }

    /**
     * 📝 CREAR UN NUEVO CLIENTE (Desde el Admin)
     */
    public function store(Request $request)
    {
        // 1. Validar la jugada (API Robusta)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20',
        ]);

        // 2. Crear al usuario forzando el rol de cliente
        $cliente = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Encriptamos la contraseña siempre
            'telefono' => $request->telefono,
            'role' => 'client', // Bloqueamos para que nadie se haga admin por accidente
        ]);

        // 3. Devolver la respuesta de éxito
        return response()->json([
            'mensaje' => '¡Fichaje exitoso! Cliente registrado.',
            'cliente' => $cliente
        ], 201);
    }
}