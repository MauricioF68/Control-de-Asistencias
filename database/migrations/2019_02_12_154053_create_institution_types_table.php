<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Ej: "Nido", "Academia"
            $table->string('slug')->unique(); // Ej: "nido", "academia-pre"
            $table->jsonb('default_config')->nullable(); // Ej: {"allows_nap": true}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_types');
    }
};