<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id('id_inscripcion'); // PK autoincremental
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
            $table->foreignId('id_evento')->constrained('eventos', 'id_evento');
            $table->dateTime('fecha_inscripcion')->useCurrent();
            $table->string('estado', 30)->default('Inscrito'); // Inscrito, Cancelado
            $table->timestamps();

            // Restricción única: un estudiante no puede inscribirse dos veces al mismo evento
            $table->unique(['id_usuario', 'id_evento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
