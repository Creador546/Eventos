<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        /*funcionalidad: preoara los campos de prueba con una pequenia descripcion
        para asegurar claridad de funciones del rol*/ 
        $now = now();

        $roles = [
            [
                'nombre'      => 'Administrador',
                'descripcion' => 'Gestiona usuarios, roles, categorías y configuraciones generales de la plataforma.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Organizador',
                'descripcion' => 'Crea y administra eventos académicos, inscripciones y registros de asistencia.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Estudiante',
                'descripcion' => 'Consulta eventos disponibles, se inscribe y accede a sus certificados.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($roles as $rol) {
            DB::table('roles')->updateOrInsert(
                ['nombre' => $rol['nombre']],
                $rol
            );
        }
    }
}