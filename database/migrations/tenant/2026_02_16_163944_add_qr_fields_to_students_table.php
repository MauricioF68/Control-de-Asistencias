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
            // Agregamos fecha de nacimiento (necesaria para tu fórmula del QR)
            $table->date('birth_date')->nullable()->after('last_name');

            // Agregamos la columna del QR (única para búsquedas rápidas)
            $table->string('qr_code')->unique()->nullable()->after('code');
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
