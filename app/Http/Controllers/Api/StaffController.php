<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tenant;
use Spatie\Permission\Models\Role; // Importamos los Roles
use Illuminate\Support\Facades\Hash; // Para encriptar contraseñas

class StaffController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validamos los datos básicos
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|integer' // <--- AHORA PEDIMOS EL ID DEL ROL
        ]);

        $tenant = Tenant::find($validated['tenant_id']);
        tenancy()->initialize($tenant);

        // 2. Verificamos que el Rol realmente exista en ESTE colegio
        $role = Role::find($validated['role_id']);
        if (!$role) {
            tenancy()->end();
            return response()->json(['error' => 'El rol seleccionado no existe'], 404);
        }

        // 3. Evitar correos duplicados
        if (User::where('email', $validated['email'])->exists()) {
            tenancy()->end();
            return response()->json(['error' => 'Este correo ya pertenece a un empleado'], 400);
        }

        // 4. Creamos al Usuario
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'is_active' => true,
            'require_password_change' => true,
        ]);

        // 5. Le asignamos el rol
        $user->assignRole($role);

        tenancy()->end();

        return response()->json([
            'message' => 'Personal registrado exitosamente',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $role->name // Mostramos el nombre del rol asignado
            ]
        ], 201);
    }
}