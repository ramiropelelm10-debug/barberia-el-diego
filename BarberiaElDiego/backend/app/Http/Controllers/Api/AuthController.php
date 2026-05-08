<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * 🚪 INICIO DE SESIÓN
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales son incorrectas.'],
            ]);
        }

        // Creamos el token de Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role, // Fundamental para redireccionar en Vue
                'phone' => $user->phone,
                'specialty' => $user->specialty
            ]
        ]);
    }

    /**
     * 👤 ACTUALIZAR PERFIL (La nueva jugada para el Barbero)
     */
    public function updateProfile(Request $request)
    {
        // Obtenemos al usuario autenticado por el token
        $user = $request->user();

        // 📝 VALIDACIÓN TÁCTICA
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed', // 'confirmed' busca un campo password_confirmation
        ]);

        // Actualizamos los datos básicos
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->specialty = $request->specialty;

        // 🛡️ Si el barbero quiere cambiar su clave
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'mensaje' => '¡Perfil actualizado con éxito, crack!',
            'user' => $user
        ], 200);
    }

    /**
     * 🚪 CERRAR SESIÓN
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    }
}