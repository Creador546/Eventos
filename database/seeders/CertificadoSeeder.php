<?php

namespace Database\Seeders;

use App\Models\Evento;
use App\Services\EmisionCertificados;
use Illuminate\Database\Seeder;

class CertificadoSeeder extends Seeder
{
    public function run(): void
    {
        $emision = app(EmisionCertificados::class);

        Evento::where('estado', 'Finalizado')
            ->get()
            ->each(fn (Evento $evento) => $emision->emitirParaEvento($evento));
    }
}
