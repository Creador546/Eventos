<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Categoria;
use App\Models\Evento;
use App\Models\Inscripcion;
use App\Services\EmisionCertificados;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizadorController extends Controller
{
    public function index(): View
    {
        $eventos = Evento::with('categoria')
            ->where('id_usuario_creador', auth()->id())
            ->withCount([
                'inscripciones as inscritos_count' => fn ($query) => $query->where('estado', 'Inscrito'),
                'inscripciones as presentes_count' => fn ($query) => $query->where('estado', 'Inscrito')
                    ->whereHas('asistencia', fn ($asistencia) => $asistencia->where('presente', true)),
            ])
            ->orderByDesc('fecha')
            ->get();

        $listaCategorias = Categoria::orderBy('nombre')->get();

        return view('organizador.eventos', compact('eventos', 'listaCategorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglasCreacion(), $this->mensajes());

        Evento::create($this->datosEvento($datos) + ['id_usuario_creador' => auth()->id()]);

        return redirect()->route('organizador.eventos.index')->with('success', 'Evento creado correctamente.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $evento = $this->eventoPropio($id);
        $datos = $request->validate($this->reglasActualizacion(), $this->mensajes());
        $inscritos = $evento->inscripciones()->where('estado', 'Inscrito')->count();

        if ($datos['cupo'] < $inscritos) {
            return back()->withErrors(['cupo' => "El cupo no puede ser menor que los {$inscritos} inscritos actuales."])->withInput();
        }

        $evento->update($this->datosEvento($datos));
        app(EmisionCertificados::class)->emitirParaEvento($evento);

        return redirect()->route('organizador.eventos.index')->with('success', 'Evento actualizado correctamente.');
    }

    public function inscritos(int $id): View
    {
        $evento = $this->eventoPropio($id)->load('categoria');
        $inscripciones = $evento->inscripciones()
            ->with(['usuario', 'asistencia.certificado'])
            ->orderByDesc('fecha_inscripcion')
            ->get();

        return view('organizador.inscritos', compact('evento', 'inscripciones'));
    }

    public function asistencia(Request $request, int $id, int $inscripcion): RedirectResponse
    {
        $evento = $this->eventoPropio($id);
        $datos = $request->validate(['presente' => ['required', 'boolean']]);
        $registro = $evento->inscripciones()
            ->where('estado', 'Inscrito')
            ->where('id_inscripcion', $inscripcion)
            ->firstOrFail();

        if (! $datos['presente'] && $registro->asistencia?->certificado()->exists()) {
            return back()->with('error', 'No se puede quitar la asistencia porque ya se emitió un certificado.');
        }

        $asistencia = Asistencia::updateOrCreate(
            ['id_inscripcion' => $registro->id_inscripcion],
            [
                'id_usuario_registro' => auth()->id(),
                'presente' => (bool) $datos['presente'],
                'fecha_registro' => now(),
            ]
        );

        if ($asistencia->presente) {
            app(EmisionCertificados::class)->emitirParaEvento($evento);
        }

        return back()->with('success', 'Asistencia actualizada correctamente.');
    }

    private function eventoPropio(int $id): Evento
    {
        return Evento::where('id_usuario_creador', auth()->id())->findOrFail($id);
    }

    private function reglasCreacion(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:5000'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'lugar' => ['required', 'string', 'max:150'],
            'cupo' => ['required', 'integer', 'min:1'],
        ];
    }

    private function reglasActualizacion(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:5000'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'lugar' => ['required', 'string', 'max:150'],
            'cupo' => ['required', 'integer', 'min:1'],
            'estado' => ['required', Rule::in(['Activo', 'Inactivo', 'Finalizado', 'Cancelado'])],
        ];
    }

    private function mensajes(): array
    {
        return [
            'fecha.after_or_equal' => 'La fecha del evento debe ser hoy o una fecha futura.',
        ];
    }

    private function datosEvento(array $datos): array
    {
        return [
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'id_categoria' => $datos['id_categoria'],
            'fecha' => $datos['fecha'],
            'hora' => $datos['hora'],
            'lugar' => $datos['lugar'],
            'cupo_maximo' => $datos['cupo'],
            'estado' => $datos['estado'] ?? 'Activo',
        ];
    }
}
