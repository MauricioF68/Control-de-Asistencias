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
    Schema::table('users', function (Blueprint $table) {
        // Botón de encendido/apagado del usuario (Por defecto entra activo)
        $table->boolean('is_active')->default(true)->after('password');

        // Obligar a cambiar clave en el primer login (Por defecto es true al crearlo)
        $table->boolean('require_password_change')->default(true)->after('is_active');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
