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
        Schema::create('justifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['medical', 'institutional', 'travel', 'personal']); // Tipos de licencia
            $table->dateTime('start_date'); // Desde cuándo
            $table->dateTime('end_date');   // Hasta cuándo
            $table->string('description')->nullable(); // Ej: "Viaje de Promoción a Cusco"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('justifications');
    }
};
