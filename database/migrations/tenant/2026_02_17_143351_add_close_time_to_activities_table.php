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
    Schema::table('activities', function (Blueprint $table) {
        // La hora exacta en que el sistema debe cerrar la asistencia automáticamente
        $table->dateTime('close_time')->nullable()->after('start_time'); 

        // Un marcador para saber si ya se ejecutó el cierre (para no hacerlo 2 veces)
        $table->boolean('is_closed')->default(false)->after('is_active');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            //
        });
    }
};
