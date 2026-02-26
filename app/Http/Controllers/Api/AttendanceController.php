<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Tenant;
use App\Models\Student;
use App\Models\Activity;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'student_id' => 'required|integer', // El ID de Pepito (ej: 1)
            'status' => 'required|in:present,absent,late,excused',
            'date' => 'required|date',
            'remarks' => 'nullable|string'
        ]);

        // 2. Conectar al Colegio
        $tenant = Tenant::find($validated['tenant_id']);
        tenancy()->initialize($tenant);

        // 3. Verificar que el alumno existe en ESTE colegio
        $student = Student::find($validated['student_id']);
        
        if (!$student) {
            return response()->json(['error' => 'Alumno no encontrado en este colegio'], 404);
        }

        // 4. Marcar Asistencia (Evita duplicados del mismo día)
        $attendance = Attendance::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'date' => $validated['date']
            ],
            [
                'status' => $validated['status'],
                'remarks' => $request->remarks
            ]
        );

        // 5. Salir
        tenancy()->end();

        return response()->json([
            'message' => 'Asistencia registrada',
            'data' => $attendance
        ], 201);
    }


    // ... (debajo de la función store)

    public function index(Request $request)
    {
        // 1. Validar qué colegio quiere ver sus datos
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'date' => 'nullable|date' // Opcional: filtrar por fecha
        ]);

        // 2. Conectar al Colegio
        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);

        // 3. Preparar la consulta
        $query = Attendance::with('student'); // Traer también los datos del alumno (nombre, apellido)

        // Si mandaron fecha, filtramos por esa fecha. Si no, traemos todo el historial.
        if ($request->has('date')) {
            $query->where('date', $request->date);
        }

        $attendances = $query->get();

        // 4. Salir
        tenancy()->end();

        return response()->json($attendances);
    }


    // ... (después de la función index)

    public function stats(Request $request)
    {
        $request->validate(['tenant_id' => 'required|exists:tenants,id']);

        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);

        // 1. Contamos cuántos alumnos hay en total
        $totalStudents = Student::where('status', 'active')->count();

        // 2. Contamos cuántos vinieron hoy
        $today = now()->format('Y-m-d');
        $presentCount = Attendance::where('date', $today)
                                  ->where('status', 'present')
                                  ->count();

        // 3. Calculamos el porcentaje (Matemática simple)
        $percentage = $totalStudents > 0 
            ? round(($presentCount / $totalStudents) * 100, 1) 
            : 0;

        tenancy()->end();

        return response()->json([
            'fecha' => $today,
            'metricas' => [
                'total_alumnos' => $totalStudents,
                'asistieron_hoy' => $presentCount,
                'porcentaje_asistencia' => $percentage . '%'
            ]
        ]);
    }


    // ... (imports necesarios arriba: use Carbon\Carbon;)

    public function scan(Request $request)
    {
        // 1. Validamos
        $request->validate([
            'tenant_id' => 'required',
            'qr_code'   => 'required|string',
            'activity_id' => 'required|integer'
        ]);

        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);        

        try {
            // 2. Buscamos al alumno
            $student = Student::where('qr_code', $request->qr_code)->first();
            if (!$student) {
                return response()->json(['error' => 'Código QR no existe en la base de datos'], 404);
            }

            // 3. Buscamos la Actividad
            $activity = Activity::find($request->activity_id);
            if (!$activity) {
                return response()->json(['error' => 'La actividad indicada no existe'], 404);
            }
            // 4. EL CEREBRO: Calculamos si es Tardanza 🧠
            $now = now(); // Hora actual

            $justification = \App\Models\Justification::where('student_id', $student->id)
                ->where('start_date', '<=', $now)
                ->where('end_date', '>=', $now)
                ->first();

            if ($justification) {
                // Si tiene justificación, guardamos como "Exonerado" o "Justificado"
                // Y NO marcamos tarde ni falta.
                Attendance::updateOrCreate(
                    ['student_id' => $student->id, 'activity_id' => $activity->id],
                    [
                        'date' => $now->toDateString(),
                        'status' => 'excused', // Estado: Exonerado
                        'remarks' => 'Justificación Activa: ' . $justification->type
                    ]
                );

                return response()->json([
                    'message' => 'Alumno con Justificación',
                    'alumno' => $student->first_name,
                    'estado' => '🛡️ JUSTIFICADO', // Icono de escudo
                    'motivo' => $justification->type
                ]);
            }
            
            // si no tiene justificacion seguimos con tardanza que start_time sea fecha. Si falló el modelo, forzamos el parseo.
            $startTime = $activity->start_time instanceof Carbon 
                ? $activity->start_time 
                : Carbon::parse($activity->start_time);

            $limitTime = $startTime->copy()->addMinutes($activity->tolerance_minutes);
            
            // Comparación
            $status = $now->lessThanOrEqualTo($limitTime) ? 'present' : 'late';

            // 5. Guardamos
            Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'activity_id' => $activity->id
                ],
                [
                    'date' => $now->toDateString(),
                    'status' => $status,
                    'remarks' => $status === 'late' ? 'Llegada tarde detectada por sistema' : 'Puntual'
                ]
            );

            return response()->json([
                'message' => '¡Lectura Exitosa!',
                'alumno' => $student->first_name . ' ' . $student->last_name,
                'hora_llegada' => $now->format('H:i:s'),
                'estado' => $status === 'present' ? '✅ PUNTUAL' : '⚠️ TARDE',
                'actividad' => $activity->name
            ]);

        } catch (\Exception $e) {
            // Si algo explota, nos dirá exactamente qué fue en JSON
            return response()->json([
                'error' => 'Error interno del servidor',
                'details' => $e->getMessage()
            ], 500);
        } finally {
            tenancy()->end();
        }
    }
}