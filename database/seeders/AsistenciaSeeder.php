<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AsistenciaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $usuarioRegistroId = DB::table('usuarios')
            ->where('correo', 'organizador@eventos.edu')
            ->value('id_usuario')
            ?? DB::table('usuarios')->value('id_usuario');

        $estudianteId = DB::table('usuarios')
            ->where('correo', 'estudiante@eventos.edu')
            ->value('id_usuario');

        if (! $usuarioRegistroId || ! $estudianteId) {
            return;
        }

        $inscripcionesEstudiante = DB::table('inscripciones')
            ->where('id_usuario', $estudianteId)
            ->orderBy('id_inscripcion')
            ->get();

        if ($inscripcionesEstudiante->isEmpty()) {
            return;
        }

        $asistencias = [];

        foreach ($inscripcionesEstudiante as $index => $inscripcion) {
            // Dejamos ejemplos variados: por ejemplo, las dos primeras presentes y la tercera ausente
            $presente = $index < 2 ? 1 : 0;

            $asistencias[] = [
                'id_inscripcion'      => $inscripcion->id_inscripcion,
                'id_usuario_registro' => $usuarioRegistroId,
                'presente'            => $presente,
                'fecha_registro'      => $now,
                'created_at'          => $now,
                'updated_at'          => $now,
            ];
        }

        foreach ($asistencias as $asistencia) {
            DB::table('asistencias')->updateOrInsert(
                ['id_inscripcion' => $asistencia['id_inscripcion']],
                $asistencia
            );
        }
    }
}