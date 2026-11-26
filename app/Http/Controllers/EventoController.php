<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Evento;
use App\Models\Inscripcion;
use Illuminate\View\View;
use Illuminate\Http\Request;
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
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'id_categoria' => ['nullable', 'exists:categorias,id_categoria'],
            'cupo' => ['nullable', 'integer', 'min:1'],
            'fecha' => ['nullable', 'date'],
            'hora' => ['nullable', 'date_format:H:i'],
            'lugar' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['nullable', 'string', 'max:50'],
        ]);

        $usuario = auth()->user();

        Evento::create([
            'id_usuario_creador' => $usuario?->id_usuario ?? $usuario?->id,
            'id_categoria' => $validated['id_categoria'] ?? null,
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'fecha' => $validated['fecha'] ?? null,
            'hora' => $validated['hora'] ?? null,
            'lugar' => $validated['lugar'] ?? 'Campus Universitario',
            'cupo_maximo' => $validated['cupo'] ?? 50,
            'estado' => $validated['estado'] ?? 'Activo',
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Evento creado correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $evento = Evento::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'id_categoria' => ['nullable', 'exists:categorias,id_categoria'],
            'cupo' => ['nullable', 'integer', 'min:1'],
            'fecha' => ['nullable', 'date'],
            'hora' => ['nullable', 'date_format:H:i'],
            'lugar' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['nullable', 'string', 'max:50'],
        ]);

        $evento->update([
            'id_categoria' => $validated['id_categoria'] ?? $evento->id_categoria,
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'fecha' => $validated['fecha'] ?? null,
            'hora' => $validated['hora'] ?? null,
            'lugar' => $validated['lugar'] ?? $evento->lugar,
            'cupo_maximo' => $validated['cupo'] ?? $evento->cupo_maximo,
            'estado' => $validated['estado'] ?? $evento->estado,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Evento actualizado correctamente.');
    }
}