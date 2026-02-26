<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Justification;
use App\Models\Tenant;
use App\Models\Student;

class JustificationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required',
            'code' => 'required', // Buscamos por DNI, más fácil para la secretaria
            'type' => 'required|in:medical,institutional,travel,personal',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);

        // Buscar alumno por DNI (Code)
        $student = Student::where('code', $request->code)->firstOrFail();

        $justification = Justification::create([
            'student_id' => $student->id,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description
        ]);

        tenancy()->end();

        return response()->json(['message' => 'Justificación creada', 'data' => $justification], 201);
    }
}