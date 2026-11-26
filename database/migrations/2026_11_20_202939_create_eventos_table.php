<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id('id_evento');
            $table->foreignId('id_usuario_creador')->constrained('usuarios', 'id_usuario');
            $table->foreignId('id_categoria')->constrained('categorias', 'id_categoria');
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->date('fecha');
            $table->time('hora');
            $table->string('lugar', 150);
            $table->unsignedInteger('cupo_maximo');
            $table->string('estado', 30)->default('Activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
