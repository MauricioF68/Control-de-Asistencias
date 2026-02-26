<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Section;
use App\Models\Grade;
use App\Models\Tenant;

class SectionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'grade_id' => 'required|integer', // ¿A qué grado pertenece?
            'name' => 'required|string'       // Ej: "A"
        ]);

        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);

        // Validamos que el grado exista en este colegio
        $grade = Grade::find($request->grade_id);
        if (!$grade) {
            tenancy()->end();
            return response()->json(['error' => 'El grado indicado no existe'], 404);
        }

        $section = Section::create([
            'grade_id' => $request->grade_id,
            'name' => $request->name
        ]);

        tenancy()->end();

        return response()->json([
            'message' => 'Sección creada exitosamente',
            'data' => $section
        ], 201);
    }
}