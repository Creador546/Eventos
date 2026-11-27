@extends('organizador.layout')
@section('title', 'Inscritos y asistencia')

@section('content')
  <a href="{{ route('organizador.eventos.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-[#0058be] mb-5"><span class="material-symbols-outlined">arrow_back</span> Volver a mis eventos</a>
  <div class="mb-7">
    <p class="text-xs uppercase tracking-widest font-semibold text-[#0058be] mb-2">Participantes del evento</p>
    <h1 class="text-3xl font-bold">{{ $evento->nombre }}</h1>
    <p class="text-sm text-[#444651] mt-2">{{ $evento->categoria?->nombre }} · {{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }} · {{ substr($evento->hora, 0, 5) }} · {{ $evento->lugar }}</p>
  </div>
  @php
    $activos = $inscripciones->where('estado', 'Inscrito');
    $presentes = $activos->filter(fn ($ins) => (bool) $ins->asistencia?->presente)->count();
  @endphp
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-7">
    <div class="org-stat"><span class="material-symbols-outlined text-[#0058be]">groups</span><span>Inscritos activos</span><strong>{{ $activos->count() }}</strong></div>
    <div class="org-stat"><span class="material-symbols-outlined text-[#004942]">how_to_reg</span><span>Presentes</span><strong>{{ $presentes }}</strong></div>
    <div class="org-stat"><span class="material-symbols-outlined text-[#0058be]">event_seat</span><span>Cupos disponibles</span><strong>{{ max(0, $evento->cupo_maximo - $activos->count()) }}</strong></div>
  </div>
  <section class="org-card" id="asistencia">
    <h2 class="text-xl font-bold mb-1">Lista de participantes</h2>
    <p class="text-sm text-[#444651] mb-5">Registra o corrige la asistencia de cada inscrito.</p>
    <div class="overflow-x-auto"><table class="w-full text-left text-sm org-table">
      <thead><tr><th>Participante</th><th>Correo</th><th>Inscripción</th><th>Estado</th><th>Asistencia</th></tr></thead>
      <tbody>
        @forelse ($inscripciones as $inscripcion)
          <tr>
            <td class="font-semibold">{{ $inscripcion->usuario?->nombre ?? 'Usuario eliminado' }}</td>
            <td>{{ $inscripcion->usuario?->correo ?? '—' }}</td>
            <td>{{ \Carbon\Carbon::parse($inscripcion->fecha_inscripcion)->format('d/m/Y H:i') }}</td>
            <td><span class="org-badge {{ $inscripcion->estado === 'Inscrito' ? 'bg-[#dce1ff] text-[#00236f]' : 'bg-[#eceef0] text-[#444651]' }}">{{ $inscripcion->estado }}</span></td>
            <td>
              @if ($inscripcion->estado === 'Inscrito')
                @if ($inscripcion->asistencia?->presente && $inscripcion->asistencia?->certificado && mb_strtolower($evento->estado) === 'finalizado')
                  <span class="org-badge bg-[#d9f4ef] text-[#004942]">Presente · certificado emitido</span>
                @else
                  <form method="POST" action="{{ route('organizador.eventos.asistencia', [$evento->id_evento, $inscripcion->id_inscripcion]) }}" class="flex items-center gap-2">
                    @csrf
                    <input type="hidden" name="presente" value="{{ $inscripcion->asistencia?->presente ? 0 : 1 }}">
                    <span class="org-badge {{ $inscripcion->asistencia?->presente ? 'bg-[#d9f4ef] text-[#004942]' : 'bg-[#eceef0] text-[#444651]' }}">{{ $inscripcion->asistencia?->presente ? 'Presente' : 'Pendiente' }}</span>
                    <button class="text-[#0058be] font-semibold hover:underline" type="submit">{{ $inscripcion->asistencia?->presente ? 'Quitar marca' : 'Marcar presente' }}</button>
                  </form>
                @endif
              @else <span class="text-[#757682]">No disponible</span> @endif
            </td>
          </tr>
        @empty <tr><td colspan="5" class="text-center text-[#757682] py-10">Aún no hay inscripciones para este evento.</td></tr>
        @endforelse
      </tbody>
    </table></div>
  </section>
@endsection
