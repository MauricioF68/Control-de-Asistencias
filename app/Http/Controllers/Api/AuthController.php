<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Pedimos las credenciales
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id', // ¿A qué colegio intenta entrar?
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Entramos a la base de datos de su colegio
        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);

        // 3. Buscamos al empleado por su correo
        $user = User::where('email', $request->email)->first();

        // 4. Verificamos que exista y que la contraseña coincida
        if (!$user || !Hash::check($request->password, $user->password)) {
            tenancy()->end();
            return response()->json(['error' => 'Credenciales incorrectas'], 401);
        }

        // 5. Verificamos si el Director lo despidió o desactivó
        if (!$user->is_active) {
            tenancy()->end();
            return response()->json(['error' => 'Cuenta desactivada. Contacta al Director.'], 403);
        }

        // 6. MAGIA: Generamos su Gafete Digital (Token Sanctum)
        $token = $user->createToken('Gafete Digital')->plainTextToken;

        tenancy()->end();

        return response()->json([
            'message' => '¡Bienvenido ' . $user->name . '!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'require_password_change' => $user->require_password_change, // Le avisamos si debe cambiar su clave
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->roles->first()->name ?? 'Sin rol'
            ]
        ]);
    }
}