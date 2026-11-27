<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Certificado;
use App\Models\Evento;
use App\Models\Inscripcion;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(): View
    {
        $eventos = Evento::with('categoria')
            ->withCount([
                'inscripciones as total_inscritos' => function ($query) {
                    $query->where('estado', 'Inscrito');
                },
                'inscripciones as asistencias_confirmadas' => function ($query) {
                    $query->whereHas('asistencia', function ($sub) {
                        $sub->where('presente', 1);
                    });
                },
                'inscripciones as certificados_emitidos' => function ($query) {
                    $query->where('estado', 'Inscrito')
                        ->whereHas('evento', fn ($evento) => $evento->where('estado', 'Finalizado'))
                        ->whereHas('asistencia', function ($sub) {
                        $sub->where('presente', 1)
                            ->whereHas('certificado');
                    });
                },
            ])
            ->latest('id_evento')
            ->get();

        $totalEventos = $eventos->count();
        $totalInscritos = Inscripcion::where('estado', 'Inscrito')->count();
        $totalAsistencias = Asistencia::where('presente', 1)->count();
        $totalCertificados = Certificado::whereHas('asistencia', function ($query) {
            $query->where('presente', true)
                ->whereHas('inscripcion', function ($inscripcion) {
                    $inscripcion->where('estado', 'Inscrito')
                        ->whereHas('evento', fn ($evento) => $evento->where('estado', 'Finalizado'));
                });
        })->count();

        $cupoTotal = (int) $eventos->sum('cupo_maximo');
        $porcentajeAforo = $cupoTotal > 0
            ? round(($totalInscritos / $cupoTotal) * 100, 1)
            : 0;

        $porcentajeAsistencia = $totalInscritos > 0
            ? round(($totalAsistencias / $totalInscritos) * 100, 1)
            : 0;

        $porcentajeCertificados = $totalAsistencias > 0
            ? round(($totalCertificados / $totalAsistencias) * 100, 1)
            : 0;

      return view('admin.reportes', compact(
            'eventos',
            'totalEventos',
            'totalInscritos',
            'totalAsistencias',
            'totalCertificados',
            'porcentajeAforo',
            'porcentajeAsistencia',
            'porcentajeCertificados'
        ));
    }

    
}
