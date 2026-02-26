<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\InstitutionType;

class TenantController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar
        $validated = $request->validate([
            'name' => 'required|string',
            'domain' => 'required|string|unique:tenants,id|alpha_dash',
            'type_slug' => 'required|exists:institution_types,slug',
            'email' => 'required|email',
        ]);

        $type = InstitutionType::where('slug', $validated['type_slug'])->first();

        // 2. Crear el Tenant (La Base de Datos)
        $tenant = Tenant::create([
            'id' => $validated['domain'],
            'institution_type_id' => $type->id,
            'status' => 'active',
            'data' => [
                'name' => $validated['name'],
                'director_email' => $validated['email']
            ]
        ]);

        $tenant->domains()->create([
            'domain' => $validated['domain'] . '.localhost',
        ]);

        // --- AQUÍ EMPIEZA LA NUEVA MAGIA ---

        // 3. Inicializar Tenancy (Cambiamos de la DB Central a la DB del Colegio)
        tenancy()->initialize($tenant);

        // 4. Crear el Usuario Director dentro de la DB del colegio
        $director = \App\Models\User::create([
            'name' => 'Director General',
            'email' => $validated['email'],
            'password' => bcrypt('password123'), // Contraseña temporal
        ]);

        // 5. Salir del modo Tenant (Volver a la central)
        tenancy()->end();

        // ------------------------------------

        return response()->json([
            'message' => 'Colegio y Director creados exitosamente',
            'tenant_id' => $tenant->id,
            'director_email' => $director->email,
            'temp_password' => 'password123'
        ], 201);
    }
}