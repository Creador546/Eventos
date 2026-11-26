<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id('id_asistencia'); // PK autoincremental
            $table->foreignId('id_inscripcion')->unique()->constrained('inscripciones', 'id_inscripcion');
            $table->foreignId('id_usuario_registro')->constrained('usuarios', 'id_usuario');
            $table->boolean('presente')->default(false);
            $table->dateTime('fecha_registro')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
