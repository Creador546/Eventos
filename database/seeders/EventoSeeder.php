<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $creadorId = DB::table('usuarios')
            ->where('correo', 'organizador@eventos.edu')
            ->value('id_usuario')
            ?? DB::table('usuarios')->value('id_usuario');

        $conferenciaId = DB::table('categorias')->where('nombre', 'Conferencia')->value('id_categoria');
        $tallerId      = DB::table('categorias')->where('nombre', 'Taller')->value('id_categoria');
        $seminarioId   = DB::table('categorias')->where('nombre', 'Seminario')->value('id_categoria');

        if (! $creadorId) {
            return;
        }

        $eventos = array_filter([
            $conferenciaId ? [
                'id_usuario_creador' => $creadorId,
                'id_categoria'       => $conferenciaId,
                'nombre'             => 'Arquitectura de Software y Buenas Prácticas',
                'descripcion'        => 'Conferencia orientada al diseño modular, mantenimiento de código y organización de proyectos académicos.',
                'fecha'              => '2026-12-05',
                'hora'               => '09:00:00',
                'lugar'              => 'Auditorio Principal',
                'cupo_maximo'        => 120,
                'estado'             => 'Activo',
                'created_at'         => $now,
                'updated_at'         => $now,
            ] : null,
            $tallerId ? [
                'id_usuario_creador' => $creadorId,
                'id_categoria'       => $tallerId,
                'nombre'             => 'Taller Práctico de Bases de Datos Relacionales',
                'descripcion'        => 'Sesión práctica sobre modelado relacional, integridad referencial, consultas SQL y optimización básica.',
                'fecha'              => '2026-12-10',
                'hora'               => '14:00:00',
                'lugar'              => 'Laboratorio de Cómputo 1',
                'cupo_maximo'        => 40,
                'estado'             => 'Activo',
                'created_at'         => $now,
                'updated_at'         => $now,
            ] : null,
            $seminarioId ? [
                'id_usuario_creador' => $creadorId,
                'id_categoria'       => $seminarioId,
                'nombre'             => 'Seminario de Gestión de Proyectos y Calidad',
                'descripcion'        => 'Espacio de análisis sobre planificación de entregables, pruebas de software y seguimiento de equipo.',
                'fecha'              => '2026-12-15',
                'hora'               => '10:30:00',
                'lugar'              => 'Aula Magna B',
                'cupo_maximo'        => 60,
                'estado'             => 'Activo',
                'created_at'         => $now,
                'updated_at'         => $now,
            ] : null,
        ]);

        foreach ($eventos as $evento) {
            DB::table('eventos')->updateOrInsert(
                ['nombre' => $evento['nombre']],
                $evento
            );
        }
    }
}
