<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;
use App\Models\Tenant;

class GradeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'name' => 'required|string' // Ej: "1ro de Secundaria"
        ]);

        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);

        $grade = Grade::create([
            'name' => $request->name
        ]);

        tenancy()->end();

        return response()->json([
            'message' => 'Grado creado exitosamente',
            'data' => $grade
        ], 201);
    }
}