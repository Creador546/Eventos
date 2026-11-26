
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificados', function (Blueprint $table) {
            $table->id('id_certificado'); // PK autoincremental
            $table->foreignId('id_asistencia')->unique()->constrained('asistencias', 'id_asistencia');
            $table->dateTime('fecha_emision')->useCurrent();
            $table->string('archivo_pdf', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificados');
    }
};