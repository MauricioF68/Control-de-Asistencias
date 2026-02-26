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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ej: "Subida al Bus 01", "Día de la Madre"
            $table->dateTime('start_time'); // Ej: 2026-05-10 08:00:00
            $table->integer('tolerance_minutes')->default(15); // Ej: 15 min de tolerancia antes de marcar 'tardanza'
            $table->boolean('is_active')->default(true); // Para cerrar la asistencia cuando termine
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
