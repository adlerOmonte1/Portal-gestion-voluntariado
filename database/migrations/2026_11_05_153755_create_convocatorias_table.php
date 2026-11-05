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
        Schema::create('convocatorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacion_id')->constrained('organizaciones')->onDelete('cascade');
            $table->foreignId('coordinador_id')->constrained('coordinadores')->onDelete('cascade');
            $table->string('actividad', 150);
            $table->text('descripcion');
            $table->dateTime('fecha_actividad');
            $table->string('ubicacion', 200);
            $table->unsignedSmallInteger('cupos');
            $table->date('plazo_postulacion');
            $table->text('perfil_requerido')->nullable();
            $table->enum('estado',['borrador','publicada','cancelada','finalizada'])->default('borrador');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('convocatorias');
    }
};
