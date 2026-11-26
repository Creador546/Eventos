<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Inscripcion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Models\Certificado;
class InscripcionController extends Controller
{
public function index()
    {
        $usuarioId = auth()->id();

        $inscripciones = Inscripcion::with(['evento.categoria'])
            ->where('id_usuario', $usuarioId)
            ->latest('fecha_inscripcion')
            ->get();

        $certificados = Certificado::with([
            'asistencia.inscripcion.evento.categoria',
            'asistencia.inscripcion.usuario',
        ])
        ->whereHas('asistencia', function ($q) use ($usuarioId) {
            $q->where('presente', true)
              ->whereHas('inscripcion', function ($sub) use ($usuarioId) {
                  $sub->where('id_usuario', $usuarioId);
              });
        })
        ->latest('fecha_emision')
        ->get();

        return view('inscripciones.inscripciones_index', compact('inscripciones', 'certificados'));
    }

    public function store(int $idEvento): RedirectResponse
    {
        $idUsuario = auth()->id();

        if (!$idUsuario) {
            return redirect()->route('login');
        }

        $resultado = DB::transaction(function () use ($idEvento, $idUsuario) {
            $evento = Evento::where('id_evento', $idEvento)
                ->lockForUpdate()
                ->firstOrFail();

            if (strtolower((string) $evento->estado) !== 'activo') {
                return [
                    'ok' => false,
                    'field' => 'estado',
                    'message' => 'Este evento no tiene inscripciones disponibles.',
                ];
            }

            $yaInscrito = Inscripcion::where('id_usuario', $idUsuario)
                ->where('id_evento', $evento->id_evento)
                ->where('estado', 'Inscrito')
                ->exists();

            if ($yaInscrito) {
                return [
                    'ok' => false,
                    'field' => 'inscripcion',
                    'message' => 'Ya te encuentras inscrito en este evento.',
                ];
            }

            $totalInscritos = Inscripcion::where('id_evento', $evento->id_evento)
                ->where('estado', 'Inscrito')
                ->count();

            if ($totalInscritos >= (int) $evento->cupo_maximo) {
                return [
                    'ok' => false,
                    'field' => 'cupo',
                    'message' => 'El evento ya alcanzó su cupo máximo.',
                ];
            }

            Inscripcion::create([
                'id_usuario' => $idUsuario,
                'id_evento' => $evento->id_evento,
                'fecha_inscripcion' => now(),
                'estado' => 'Inscrito',
            ]);

            return ['ok' => true];
        });

        if (!$resultado['ok']) {
            return back()->withErrors([
                $resultado['field'] => $resultado['message'],
            ]);
        }

        return back()->with('success', 'Inscripción registrada correctamente.');

        
    }

   public function destroy(int $idInscripcion): RedirectResponse
{
    $idUsuario = auth()->id();

    if (!$idUsuario) {
        return redirect()->route('login');
    }

    DB::transaction(function () use ($idInscripcion, $idUsuario) {
        $inscripcion = Inscripcion::where('id_inscripcion', $idInscripcion)
            ->where('id_usuario', $idUsuario)
            ->lockForUpdate()
            ->firstOrFail();

        if ($inscripcion->evento) {
            Evento::where('id_evento', $inscripcion->id_evento)
                ->lockForUpdate()
                ->first();
        }

        // Si prefieres cambiar estado en vez de borrar la fila, usa:
        // $inscripcion->update(['estado' => 'Cancelada']);
        $inscripcion->delete();
    });

    return redirect()
        ->route('inscripciones.index')
        ->with('success', 'Inscripción cancelada correctamente.');
}



//inscritos por evento
public function inscritosPorEvento(int $idEvento): View
{
    $evento = Evento::where('id_evento', $idEvento)->firstOrFail();

    $inscripciones = Inscripcion::with(['usuario', 'evento.categoria'])
        ->where('id_evento', $evento->id_evento)
        ->latest('fecha_inscripcion')
        ->get();

    return view('admin.admin_inscritos', compact('evento', 'inscripciones'));
}
}