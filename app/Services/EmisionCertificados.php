<?php

namespace App\Services;

use App\Models\Asistencia;
use App\Models\Certificado;
use App\Models\Evento;
use Carbon\Carbon;

class EmisionCertificados
{
    public function eventoFinalizado(?Evento $evento): bool
    {
        return $evento !== null && mb_strtolower(trim((string) $evento->estado)) === 'finalizado';
    }

    public function emitirParaEvento(Evento $evento): void
    {
        if (! $this->eventoFinalizado($evento)) {
            return;
        }

        Asistencia::with('inscripcion.evento', 'inscripcion.usuario')
            ->where('presente', true)
            ->whereHas('inscripcion', function ($query) use ($evento) {
                $query->where('id_evento', $evento->id_evento)
                    ->where('estado', 'Inscrito')
                    ->whereHas('usuario', fn ($usuario) => $usuario->where('id_rol', 3));
            })
            ->get()
            ->each(fn (Asistencia $asistencia) => $this->emitir($asistencia));
    }

    public function emitirParaUsuario(int $usuarioId): void
    {
        Asistencia::with('inscripcion.evento', 'inscripcion.usuario')
            ->where('presente', true)
            ->whereHas('inscripcion', function ($query) use ($usuarioId) {
                $query->where('id_usuario', $usuarioId)
                    ->where('estado', 'Inscrito')
                    ->whereHas('usuario', fn ($usuario) => $usuario->where('id_rol', 3));
            })
            ->get()
            ->each(fn (Asistencia $asistencia) => $this->emitir($asistencia));
    }

    private function emitir(Asistencia $asistencia): void
    {
        $evento = $asistencia->inscripcion?->evento;

        if (! $asistencia->presente || ! $this->eventoFinalizado($evento)) {
            return;
        }

        $certificado = Certificado::firstOrCreate(
            ['id_asistencia' => $asistencia->id_asistencia],
            [
                'fecha_emision' => now(),
                'archivo_pdf' => "certificados/certificado-asistencia-{$asistencia->id_asistencia}.pdf",
            ]
        );

        // Corrige registros de prueba emitidos antes de la fecha del evento.
        if (! $certificado->wasRecentlyCreated && $certificado->fecha_emision
            && Carbon::parse($certificado->fecha_emision)->toDateString() < Carbon::parse($evento->fecha)->toDateString()) {
            $certificado->update(['fecha_emision' => now()]);
        }
    }
}
