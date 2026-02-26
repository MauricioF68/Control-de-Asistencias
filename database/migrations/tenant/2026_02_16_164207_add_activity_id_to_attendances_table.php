<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Ahora la asistencia pertenece a una Actividad específica
            $table->foreignId('activity_id')->nullable()->after('student_id')->constrained()->onDelete('cascade');

            // Eliminamos la restricción anterior de (student_id + date) 
            // porque ahora un alumno puede tener 2 asistencias el mismo día (Clase AM y Evento PM)
            $table->dropUnique(['student_id', 'date']);

            // Creamos una nueva regla: Un alumno solo puede marcar UNA vez por ACTIVIDAD
            $table->unique(['student_id', 'activity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            //
        });
    }
};
