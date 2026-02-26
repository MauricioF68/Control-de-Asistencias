<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tenant;
use App\Models\Activity;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Justification;
use Carbon\Carbon;

class CloseAttendanceActivities extends Command
{
    // El nombre del comando que ejecutará el servidor
    protected $signature = 'attendance:close';
    protected $description = 'Cierra actividades vencidas y marca faltas/justificaciones automáticamente';

    public function handle()
    {
        $this->info('🤖 Iniciando el Robot de Asistencias...');

        // 1. Recorremos TODOS los colegios (Tenants)
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            $this->info("🔍 Revisando colegio: {$tenant->id}");
            
            // Entramos a la DB del colegio
            tenancy()->initialize($tenant);

            // 2. Buscamos actividades que DEBEN cerrarse y aún no lo están
            $activitiesToClose = Activity::where('is_closed', false)
                                         ->where('close_time', '<=', now()) // Ya pasó la hora
                                         ->get();

            foreach ($activitiesToClose as $activity) {
                $this->processActivity($activity);
            }

            // Salimos del colegio
            tenancy()->end();
        }

        $this->info('✅ Proceso terminado.');
    }

    private function processActivity($activity)
    {
        $this->info("   -> Cerrando actividad: {$activity->name}");

        // A. Buscamos alumnos que NO tienen asistencia en esta actividad
        // "Traeme los alumnos donde NO exista una asistencia para esta activity_id"
        $missingStudents = Student::whereDoesntHave('attendances', function ($query) use ($activity) {
            $query->where('activity_id', $activity->id);
        })->where('status', 'active')->get();

        $count = 0;

        // B. Procesamos a los faltantes uno por uno
        foreach ($missingStudents as $student) {
            
            // ¿Tiene justificación vigente?
            $justification = Justification::where('student_id', $student->id)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->first();

            $status = $justification ? 'excused' : 'absent';
            $remarks = $justification 
                ? "Cierre Automático: Justificado ({$justification->type})" 
                : "Cierre Automático: Falta Injustificada";

            // Creamos la asistencia automática
            Attendance::create([
                'student_id' => $student->id,
                'activity_id' => $activity->id,
                'date' => now()->toDateString(),
                'status' => $status,
                'remarks' => $remarks
            ]);
            
            $count++;
        }

        // C. Marcamos la actividad como CERRADA para no volver a procesarla
        $activity->update(['is_closed' => true]);
        
        $this->info("      - Se generaron {$count} registros automáticos.");
    }
}