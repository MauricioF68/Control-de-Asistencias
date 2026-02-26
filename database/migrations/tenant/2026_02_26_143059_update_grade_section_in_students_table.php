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
        Schema::table('students', function (Blueprint $table) {
            // 1. Borramos las columnas de texto viejo que ya no sirven
            $table->dropColumn(['grade', 'section']);
            
            // 2. Agregamos el ID de la sección (que a su vez ya sabe a qué grado pertenece)
            $table->foreignId('section_id')->nullable()->after('birth_date')->constrained()->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            //
        });
    }
};
