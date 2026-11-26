<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CertificadoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $asistenciasPresentes = DB::table('asistencias')
            ->where('presente', 1)
            ->orderBy('id_asistencia')
            ->pluck('id_asistencia');

        if ($asistenciasPresentes->isEmpty()) {
            return;
        }

        foreach ($asistenciasPresentes as $idAsistencia) {
            DB::table('certificados')->updateOrInsert(
                ['id_asistencia' => $idAsistencia],
                [
                    'fecha_emision' => $now,
                    'archivo_pdf'   => "certificados/certificado-asistencia-{$idAsistencia}.pdf",
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]
            );
        }
    }
}
