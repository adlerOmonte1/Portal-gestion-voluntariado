<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('postulacion_id')->unique()->constrained('postulaciones')->onDelete('cascade'); // una asistencia por postulacion
            $table->boolean('asistio')->default(false);
            $table->unsignedTinyInteger('horas')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};