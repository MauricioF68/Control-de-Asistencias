<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Tenant;
use App\Models\Section;
use App\Models\Guardian; // <--- Importamos el modelo del Apoderado

class StudentController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validamos los datos del Alumno Y del Apoderado al mismo tiempo
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            // Datos del Alumno
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'code' => 'required|string', 
            'birth_date' => 'required|date',
            'section_id' => 'required|integer',
            // Datos del Apoderado (Nuevos)
            'guardian_document' => 'required|string',
            'guardian_first_name' => 'required|string',
            'guardian_last_name' => 'required|string',
            'guardian_phone' => 'required|string',
            'guardian_email' => 'nullable|email'
        ]);

        // 2. Entramos al colegio
        $tenant = Tenant::find($validated['tenant_id']);
        tenancy()->initialize($tenant);

        // 3. Verificamos la sección
        $section = Section::find($validated['section_id']);
        if (!$section) {
            tenancy()->end();
            return response()->json(['error' => 'La sección indicada no existe en este colegio'], 404);
        }

        // 4. MAGIA: Buscamos o Creamos al Apoderado 🎩✨
        // Busca por 'document'. Si no lo encuentra, lo crea con los datos del segundo bloque.
        $guardian = Guardian::firstOrCreate(
            ['document' => $validated['guardian_document']], 
            [
                'first_name' => $validated['guardian_first_name'],
                'last_name' => $validated['guardian_last_name'],
                'phone' => $validated['guardian_phone'],
                'email' => $validated['guardian_email'] ?? null
            ]
        );

        // 5. Creamos al alumno y lo vinculamos con su apoderado
        $student = Student::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'code' => $validated['code'],
            'birth_date' => $validated['birth_date'],
            'section_id' => $validated['section_id'],
            'guardian_id' => $guardian->id, // <--- ¡Aquí lo conectamos!
            'status' => 'active'
        ]);

        // 6. Salimos
        tenancy()->end();

        return response()->json([
            'message' => 'Alumno y Apoderado registrados exitosamente',
            'student' => $student,
            'guardian' => $guardian // Devolvemos también los datos del apoderado para confirmar
        ], 201);
    }
}