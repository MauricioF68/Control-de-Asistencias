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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade'); // Relación con el alumno
            $table->date('date'); // Fecha de la asistencia
            $table->enum('status', ['present', 'absent', 'late', 'excused']); // Estado
            $table->string('remarks')->nullable(); // Observaciones (ej: "Llegó sin uniforme")
            $table->timestamps();
            
            // Evitar que marquen asistencia dos veces al mismo alumno el mismo día
            $table->unique(['student_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
