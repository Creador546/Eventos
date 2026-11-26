<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $adminRolId = DB::table('roles')->where('nombre', 'Administrador')->value('id_rol');
        $organizadorRolId = DB::table('roles')->where('nombre', 'Organizador')->value('id_rol');
        $estudianteRolId = DB::table('roles')->where('nombre', 'Estudiante')->value('id_rol');

        $usuarios = array_filter([
            $adminRolId ? [
                'id_rol'     => $adminRolId,
                'nombre'     => 'Administrador General',
                'correo'     => 'admin@eventos.edu',
                'contrasena' => Hash::make('Admin1234!'),
                'estado'     => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ] : null,
            $organizadorRolId ? [
                'id_rol'     => $organizadorRolId,
                'nombre'     => 'Coordinador Académico',
                'correo'     => 'organizador@eventos.edu',
                'contrasena' => Hash::make('Organizador1234!'),
                'estado'     => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ] : null,
            $estudianteRolId ? [
                'id_rol'     => $estudianteRolId,
                'nombre'     => 'Estudiante de Prueba',
                'correo'     => 'estudiante@eventos.edu',
                'contrasena' => Hash::make('Estudiante1234!'),
                'estado'     => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ] : null,
        ]);

        foreach ($usuarios as $usuario) {
            DB::table('usuarios')->updateOrInsert(
                ['correo' => $usuario['correo']],
                $usuario
            );
        }
    }
}