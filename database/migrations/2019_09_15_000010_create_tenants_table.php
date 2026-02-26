<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            // El ID será un string (ej: "sanagustin") que servirá de subdominio
            $table->string('id')->primary(); 

            // Relación con el tipo de institución
            $table->foreignId('institution_type_id')->constrained('institution_types');

            // Datos visuales para el Panel Super Admin (Carga rápida)
            $table->string('logo_path')->nullable(); 
            $table->string('primary_color', 7)->default('#000000'); // Hex code
            
            // Estado del servicio
            $table->enum('status', ['active', 'suspended', 'onboarding'])->default('onboarding');

            // Data obligatoria de Tenancy (JSONB para flexibilidad futura)
            $table->jsonb('data')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
