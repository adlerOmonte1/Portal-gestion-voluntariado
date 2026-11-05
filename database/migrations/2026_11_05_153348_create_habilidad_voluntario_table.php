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
        Schema::create('habilidad_voluntario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habilidad_id')->constrained('habilidades')->onDelete('cascade');
            $table->foreignId('voluntario_id')->constrained('voluntarios')->onDelete('cascade');
            $table->primary(['habilidad_id', 'voluntario_id']); // para que no repita la misma habilidad para el mismo voluntario
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habilidad_voluntario');
    }
};
