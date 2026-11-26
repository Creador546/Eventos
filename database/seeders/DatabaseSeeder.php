<?php

//esta parte se modifico para que los seeder se ejecuten en orden y evitar que 
//errores en la generacion de los datos de prueba de la bd
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            CategoriaSeeder::class,
            UsuarioSeeder::class,
            EventoSeeder::class,
            InscripcionSeeder::class,
            AsistenciaSeeder::class,
            CertificadoSeeder::class,
        ]);
    }
}
