<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // Método para crear un Rol y asignarle permisos
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'name' => 'required|string', // Ej: "Auxiliar"
            'permissions' => 'nullable|array', // Ej: ["escanear-qr", "crear-justificacion"]
            'permissions.*' => 'string'
        ]);

        // 1. Entramos al colegio
        $tenant = Tenant::find($validated['tenant_id']);
        tenancy()->initialize($tenant);

        // 2. Creamos el Rol
        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web' // Requerido por Spatie
        ]);

        // 3. Le asignamos los Permisos (Endpoints)
        if (!empty($validated['permissions'])) {
            foreach ($validated['permissions'] as $permName) {
                // Si el permiso no existe en la base de datos, lo creamos
                $permission = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
                // Se lo pegamos al rol
                $role->givePermissionTo($permission);
            }
        }

        tenancy()->end();

        return response()->json([
            'message' => 'Rol creado y configurado exitosamente',
            'role' => $role,
            'permissions' => $role->permissions->pluck('name') // Devolvemos la lista de poderes
        ], 201);
    }
}