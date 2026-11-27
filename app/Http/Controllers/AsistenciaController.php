<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Evento;
use App\Models\Inscripcion;
use App\Services\EmisionCertificados;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    public function index(?int $idEvento = null): View
    {
        $evento = null;
        $inscripciones = collect();

        if ($idEvento !== null) {
            $evento = Evento::with('categoria')
                ->where('id_evento', $idEvento)
                ->firstOrFail();

            $inscripciones = Inscripcion::with(['usuario', 'asistencia.certificado'])
                ->where('id_evento', $evento->id_evento)
                ->latest('fecha_inscripcion')
                ->get();
        }

        $asistencias = Asistencia::with(['inscripcion.usuario', 'inscripcion.evento', 'usuarioRegistro', 'certificado'])
            ->when($idEvento !== null, function ($query) use ($idEvento) {
                $query->whereHas('inscripcion', function ($q) use ($idEvento) {
                    $q->where('id_evento', $idEvento);
                });
            })
            ->orderByDesc('fecha_registro')
            ->get();

        return view('admin.admin_inscritos', compact('evento', 'inscripciones', 'asistencias', 'idEvento'));
    }

    public function store(Request $request, int $idInscripcion): RedirectResponse
    {
        $inscripcion = Inscripcion::findOrFail($idInscripcion);

        $validated = $request->validate([
            'presente' => ['required', 'boolean'],
            'id_usuario_registro' => ['required', 'integer', 'exists:usuarios,id_usuario'],
        ]);

        $asistencia = Asistencia::updateOrCreate(
            ['id_inscripcion' => $inscripcion->id_inscripcion],
            [
                'id_usuario_registro' => $validated['id_usuario_registro'],
                'presente' => (bool) $validated['presente'],
                'fecha_registro' => now(),
            ]
        );

        if ($asistencia->presente) {
            app(EmisionCertificados::class)->emitirParaEvento($inscripcion->evento);
        }

        return back()->with('success', 'Asistencia registrada correctamente.');
    }
}
