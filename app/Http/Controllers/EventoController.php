<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Evento;
use App\Models\Inscripcion;
use App\Services\EmisionCertificados;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventoController extends Controller
{
    public function index(): View
    {
        $eventos = Evento::with(['categoria', 'creador'])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('eventos.index', compact('eventos'));
    }

    public function dashboardEstudiante(): View
    {
        $usuarioId = auth()->id();

        $eventos = Evento::with(['categoria', 'creador'])
            ->withCount(['inscripciones as inscritos_count' => function ($query) {
                $query->where('estado', 'Inscrito');
            }])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        $categorias = Categoria::orderBy('nombre')->get();

        $eventosInscritosIds = Inscripcion::where('id_usuario', $usuarioId)
            ->where('estado', 'Inscrito')
            ->pluck('id_evento')
            ->toArray();

        return view('estudiante.estudiante', compact('eventos', 'categorias', 'eventosInscritosIds'));
    }

    public function show(int $id): View
    {
        $evento = Evento::with(['categoria', 'creador', 'inscripciones.usuario'])
            ->withCount(['inscripciones as inscritos_count' => function ($query) {
                $query->where('estado', 'Inscrito');
            }])
            ->findOrFail($id);

        return view('eventos.mostrar_evento', compact('evento'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->reglasCreacion(),
            $this->mensajesEvento()
        );

        $usuario = auth()->user();

        Evento::create([
            'id_usuario_creador' => $usuario?->id_usuario ?? $usuario?->id,
            'id_categoria' => $validated['id_categoria'],
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'lugar' => $validated['lugar'] ?? 'Campus Universitario',
            'cupo_maximo' => $validated['cupo'],
            'estado' => 'Activo',
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Evento creado correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $evento = Evento::findOrFail($id);

        $validated = $request->validate(
            $this->reglasActualizacion(),
            $this->mensajesEvento()
        );

        $evento->update([
            'id_categoria' => $validated['id_categoria'],
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'lugar' => $validated['lugar'] ?? $evento->lugar,
            'cupo_maximo' => $validated['cupo'],
            'estado' => $validated['estado'] ?? $evento->estado,
        ]);

        app(EmisionCertificados::class)->emitirParaEvento($evento);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Evento actualizado correctamente.');
    }

    public function destroy(int $id)
    {
        $evento = Evento::findOrFail($id);

        try {
            $evento->delete();

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Evento eliminado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'No se puede eliminar el evento porque tiene registros asociados (inscripciones, asistencias o certificados).');
        }
    }

    private function reglasCreacion(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
            'cupo' => ['required', 'integer', 'min:1'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'lugar' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }

    private function reglasActualizacion(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
            'cupo' => ['required', 'integer', 'min:1'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'lugar' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['nullable', 'string', 'max:50'],
        ];
    }

    private function mensajesEvento(): array
    {
        return [
            'nombre.required' => 'El nombre del evento es obligatorio.',
            'nombre.max' => 'El nombre del evento no puede superar los 255 caracteres.',
            'id_categoria.required' => 'Debes seleccionar una categoría.',
            'id_categoria.exists' => 'La categoría seleccionada no es válida.',
            'cupo.required' => 'El cupo máximo es obligatorio.',
            'cupo.integer' => 'El cupo máximo debe ser un número entero.',
            'cupo.min' => 'El cupo máximo debe ser de al menos 1.',
            'fecha.required' => 'La fecha del evento es obligatoria.',
            'fecha.date' => 'Ingresa una fecha válida.',
            'fecha.after_or_equal' => 'La fecha del evento debe ser hoy o una fecha futura.',
            'hora.required' => 'La hora del evento es obligatoria.',
            'hora.date_format' => 'La hora debe tener el formato HH:MM (por ejemplo, 14:30).',
        ];
    }
}
