<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InscripcionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $estudianteId = DB::table('usuarios')
            ->where('correo', 'estudiante@eventos.edu')
            ->value('id_usuario')
            ?? DB::table('usuarios')->value('id_usuario');

        if (! $estudianteId) {
            return;
        }

        $eventoArquitecturaId = DB::table('eventos')
            ->where('nombre', 'Arquitectura de Software y Buenas Prácticas')
            ->value('id_evento');

        $eventoTallerId = DB::table('eventos')
            ->where('nombre', 'Taller Práctico de Bases de Datos Relacionales')
            ->value('id_evento');

        $eventoSeminarioId = DB::table('eventos')
            ->where('nombre', 'Seminario de Gestión de Proyectos y Calidad')
            ->value('id_evento');

        $inscripciones = array_filter([
            $eventoArquitecturaId ? [
                'id_usuario'        => $estudianteId,
                'id_evento'         => $eventoArquitecturaId,
                'fecha_inscripcion' => $now,
                'estado'            => 'Inscrito',
                'created_at'        => $now,
                'updated_at'        => $now,
            ] : null,
            $eventoTallerId ? [
                'id_usuario'        => $estudianteId,
                'id_evento'         => $eventoTallerId,
                'fecha_inscripcion' => $now,
                'estado'            => 'Inscrito',
                'created_at'        => $now,
                'updated_at'        => $now,
            ] : null,
            $eventoSeminarioId ? [
                'id_usuario'        => $estudianteId,
                'id_evento'         => $eventoSeminarioId,
                'fecha_inscripcion' => $now,
                'estado'            => 'Inscrito',
                'created_at'        => $now,
                'updated_at'        => $now,
            ] : null,
        ]);

        foreach ($inscripciones as $inscripcion) {
            DB::table('inscripciones')->updateOrInsert(
                [
                    'id_usuario' => $inscripcion['id_usuario'],
                    'id_evento'  => $inscripcion['id_evento'],
                ],
                $inscripcion
            );
        }
    }
}
