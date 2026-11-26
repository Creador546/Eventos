<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categorias = [
            [
                'nombre'      => 'Conferencia',
                'descripcion' => 'Exposición académica magistral a cargo de ponentes o especialistas sobre un tema central.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Taller',
                'descripcion' => 'Sesión práctica y participativa orientada al desarrollo de habilidades técnicas o aplicadas.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Seminario',
                'descripcion' => 'Encuentro de estudio, análisis y discusión profunda sobre líneas de investigación o temas específicos.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Congreso',
                'descripcion' => 'Evento académico de mayor alcance que reúne múltiples ponencias, mesas y actividades de la comunidad.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($categorias as $categoria) {
            DB::table('categorias')->updateOrInsert(
                ['nombre' => $categoria['nombre']],
                $categoria
            );
        }
    }
}
