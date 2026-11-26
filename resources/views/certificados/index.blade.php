<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Certificados - Plataforma de Eventos Académicos</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@400,0..1" rel="stylesheet">
  <style>
    body {
      font-family: "Inter", system-ui, -apple-system, sans-serif;
      background-color: #f4f6f9;
      color: #1e2430;
    }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      vertical-align: middle;
    }
  </style>
</head>
<body class="min-h-screen antialiased">
  <header class="bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined text-blue-800 text-2xl">workspace_premium</span>
        <span class="font-semibold text-slate-900 text-base">Mis Certificados</span>
      </div>

      <a
        href="{{ route('home') }}"
        class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-blue-800 transition-colors"
      >
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        <span>Volver al panel</span>
      </a>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-6 py-8">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-slate-900">Certificados disponibles</h1>
      <p class="text-sm text-slate-600 mt-1">
        Descarga tus constancias de asistencia de los eventos completados.
      </p>
    </div>

    @if (session('error'))
      <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 flex items-center gap-2">
        <span class="material-symbols-outlined text-lg">error</span>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    @if ($certificados->isEmpty())
      <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
        <span class="material-symbols-outlined text-4xl text-slate-400 mb-2">award_star</span>
        <h2 class="text-base font-semibold text-slate-800">Aún no tienes certificados emitidos</h2>
        <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
          Cuando completes un evento y se registre tu asistencia, tu certificado aparecerá aquí para descargarlo.
        </p>
      </div>
    @else
      <div class="space-y-4">
        @foreach ($certificados as $certificado)
          @php
            $evento = $certificado->asistencia?->inscripcion?->evento;
            $folio = 'CERT-' . str_pad($certificado->id_certificado ?? $certificado->id ?? 0, 5, '0', STR_PAD_LEFT);
            $fechaEmision = !empty($certificado->fecha_emision)
              ? \Carbon\Carbon::parse($certificado->fecha_emision)->format('d/m/Y')
              : 'Sin fecha';
          @endphp

          <article class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:border-slate-300 transition-colors">
            <div class="space-y-1.5 min-w-0">
              <div class="flex flex-wrap items-center gap-2.5 text-xs text-slate-500">
                <span class="font-mono font-semibold text-blue-800 bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-md">
                  {{ $folio }}
                </span>
                <span class="inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-sm">calendar_today</span>
                  Emitido: {{ $fechaEmision }}
                </span>
              </div>

              <h2 class="text-lg font-semibold text-slate-900 truncate">
                {{ $evento->nombre ?? 'Evento Académico' }}
              </h2>

              @if (!empty($evento?->descripcion))
                <p class="text-sm text-slate-600 line-clamp-2">
                  {{ $evento->descripcion }}
                </p>
              @endif
            </div>

            <div class="shrink-0">
              <a
                href="{{ route('certificados.descargar', $certificado) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-800 hover:bg-blue-900 text-white text-sm font-medium px-4 py-2.5 transition-colors"
              >
                <span class="material-symbols-outlined text-lg">download</span>
                <span>Descargar PDF</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </main>
</body>
</html>