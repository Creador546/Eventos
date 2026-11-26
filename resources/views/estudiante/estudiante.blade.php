<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="web_dashboard" name="shell-type">
  <title>Eventos Académicos Disponibles - Estudiante</title>

  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;family=Plus+Jakarta+Sans:wght@100..900&amp;display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/estudiante.css') }}">

  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "secondary": "#0058be",
            "surface-container": "#eceef0",
            "on-primary-fixed-variant": "#264191",
            "tertiary-fixed": "#89f5e7",
            "on-primary-container": "#90a8ff",
            "inverse-surface": "#2d3133",
            "on-tertiary-fixed": "#00201d",
            "on-secondary-container": "#fefcff",
            "on-secondary-fixed": "#001a42",
            "on-secondary-fixed-variant": "#004395",
            "on-surface": "#191c1e",
            "on-tertiary-container": "#4ebdb0",
            "secondary-fixed-dim": "#adc6ff",
            "secondary-fixed": "#d8e2ff",
            "on-tertiary-fixed-variant": "#005049",
            "on-secondary": "#ffffff",
            "surface-variant": "#e0e3e5",
            "surface": "#f7f9fb",
            "error": "#ba1a1a",
            "inverse-on-surface": "#eff1f3",
            "on-primary": "#ffffff",
            "surface-bright": "#f7f9fb",
            "surface-dim": "#d8dadc",
            "primary-fixed": "#dce1ff",
            "on-error-container": "#93000a",
            "on-primary-fixed": "#00164e",
            "on-surface-variant": "#444651",
            "on-tertiary": "#ffffff",
            "surface-container-lowest": "#ffffff",
            "tertiary-fixed-dim": "#6bd8cb",
            "inverse-primary": "#b6c4ff",
            "surface-container-low": "#f2f4f6",
            "outline": "#757682",
            "background": "#f7f9fb",
            "outline-variant": "#c5c5d3",
            "surface-tint": "#4059aa",
            "primary-fixed-dim": "#b6c4ff",
            "surface-container-high": "#e6e8ea",
            "on-background": "#191c1e",
            "secondary-container": "#2170e4",
            "error-container": "#ffdad6",
            "tertiary-container": "#004942",
            "primary-container": "#1e3a8a",
            "tertiary": "#00312c",
            "on-error": "#ffffff",
            "primary": "#00236f",
            "surface-container-highest": "#e0e3e5"
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          spacing: {
            "space-xl": "2.5rem",
            "space-md": "1rem",
            "space-xs": "0.25rem",
            "gutter": "1.5rem",
            "margin": "2rem",
            "space-sm": "0.5rem",
            "space-lg": "1.5rem"
          },
          fontFamily: {
            "label-md": ["Inter"],
            "label-sm": ["Inter"],
            "body-lg": ["Inter"],
            "caption": ["Inter"],
            "headline-md": ["Plus Jakarta Sans"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "headline-lg": ["Plus Jakarta Sans"],
            "body-md": ["Inter"]
          },
          fontSize: {
            "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }],
            "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" }],
            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
            "caption": ["11px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "500" }],
            "headline-md": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
            "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
            "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
            "headline-lg": ["30px", { "lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen">
  <aside class="fixed left-0 top-16 bottom-0 w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-30 flex flex-col justify-between">
    <div class="p-space-md">
      <div class="px-space-sm mb-space-sm">
        <span class="font-label-sm text-caption text-outline uppercase tracking-wider">Navegación Alumno</span>
      </div>
      <nav class="flex flex-col gap-space-xs">
        <a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-md transition-colors bg-primary-container text-on-primary shadow-sm" href="{{ route('estudiante.dashboard') }}">
          <span class="material-symbols-outlined text-[20px]">event_available</span>
          <span>Eventos Disponibles</span>
        </a>
        <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" href="{{ route('inscripciones.index') }}">
          <span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
          <span>Mis Inscripciones</span>
        </a>
        <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" href="{{ route('certificados.index') }}">
          <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
          <span>Certificados</span>
        </a>
      </nav>
    </div>
    <div class="p-space-md bg-surface-container-low">
      <div class="flex items-center gap-space-xs font-caption text-caption text-outline mb-space-xs">
        <span class="material-symbols-outlined text-[14px] text-tertiary-container">lock</span>
        <span>Conexión Segura TLS 1.3</span>
      </div>
      <div class="font-caption text-caption text-outline leading-tight">© Plataforma de Eventos Académicos</div>
    </div>
  </aside>

  <header class="fixed top-0 left-0 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-space-lg flex items-center justify-between">
    <div class="flex items-center gap-space-md">
      <button aria-label="Colapsar menú lateral" class="p-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors flex items-center justify-center" type="button">
        <span class="material-symbols-outlined text-[24px]">menu</span>
      </button>
      <div class="flex items-center gap-space-sm">
        <div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center">
          <span class="material-symbols-outlined text-on-primary text-[20px]">school</span>
        </div>
        <span class="font-headline-md text-headline-md text-primary tracking-tight">Plataforma de Eventos Académicos</span>
      </div>
    </div>

    <div class="flex items-center gap-space-lg">
      <div class="flex items-center gap-space-sm pl-space-md">
        <div class="text-right">
          <div class="font-label-md text-label-md text-on-surface">{{ auth()->user()->nombre }}</div>
          <div class="font-caption text-caption text-primary-container font-semibold uppercase tracking-wider">Estudiante</div>
        </div>
        <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
        </div>
      </div>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg font-label-md text-label-md bg-surface-container-high text-on-surface hover:bg-error-container hover:text-on-error-container transition-colors cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">logout</span>
          <span>Cerrar sesión</span>
        </button>
      </form>
    </div>
  </header>

  <div class="pl-72">
    <main class="w-full min-h-screen pt-16 bg-surface">
      <div class="flex flex-col w-full">
        <div class="px-gutter py-space-lg flex flex-col gap-space-lg max-w-7xl mx-auto w-full">
          <!-- Header / Subheader Section -->
          <header class="flex flex-col gap-space-xs">
            <div class="flex items-center gap-space-xs text-primary-container">
              <span class="material-symbols-outlined text-[16px]">school</span>
              <span class="font-caption text-caption font-semibold tracking-wider uppercase">Portal del Estudiante</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Eventos Académicos Disponibles</h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl leading-relaxed">
              Explora la oferta académica institucional de conferencias, seminarios, congresos y talleres. Inscríbete a eventos con cupos activos y obtén tu constancia de participación con validez curricular.
            </p>
          </header>

          <!-- Filter & Search Toolbar -->
          <section aria-label="Filtros de eventos" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col md:flex-row items-stretch md:items-center justify-between gap-space-md">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-md flex-1">
              <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-space-md flex items-center pointer-events-none text-outline">
                  <span class="material-symbols-outlined text-[20px]">search</span>
                </div>
                <input aria-label="Buscar eventos" class="w-full h-11 pl-11 pr-space-md bg-surface rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#1e3a8a] transition-all" id="search-input" placeholder="Buscar por título, temática, ponente o facultad..." type="search">
              </div>

              <div class="relative w-full sm:w-64">
                <label class="sr-only" for="category-select">Filtrar por categoría</label>
                <div class="absolute inset-y-0 left-0 pl-space-sm flex items-center pointer-events-none text-outline">
                  <span class="material-symbols-outlined text-[18px]">tune</span>
                </div>
                <select class="w-full h-11 pl-10 pr-space-lg bg-surface rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#1e3a8a] transition-all appearance-none cursor-pointer" id="category-select">
                  <option value="">Todas las categorías</option>
                  @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre }}</option>
                  @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-space-sm flex items-center pointer-events-none text-outline">
                  <span class="material-symbols-outlined text-[18px]">expand_more</span>
                </div>
              </div>
            </div>

            <div class="flex items-center justify-between sm:justify-end gap-space-md pt-space-xs sm:pt-0">
              <button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors focus:outline-none focus:shadow-[0_0_0_2px_#1e3a8a]" id="clear-filters-btn" type="button">
                <span class="material-symbols-outlined text-[18px]">filter_alt_off</span>
                <span>Limpiar filtros</span>
              </button>
              <span class="font-label-sm text-label-sm text-outline px-space-sm py-1 bg-surface-container rounded-full" id="events-counter">
                Mostrando {{ $eventos->count() }} {{ $eventos->count() === 1 ? 'evento disponible' : 'eventos disponibles' }}
              </span>
            </div>
          </section>

          <!-- Event Cards Grid (2 Columns) -->
          @if ($eventos->isEmpty())
            <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm text-center text-on-surface-variant">
              No hay eventos académicos registrados por el momento.
            </div>
          @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-lg" id="events-grid">
              @foreach ($eventos as $evento)
                @php
                  $inscritos = $evento->inscritos_count ?? 0;
                  $cupoMaximo = max(1, (int) $evento->cupo_maximo);
                  $cuposRestantes = max(0, (int) $evento->cupo_maximo - $inscritos);
                  $porcentaje = min(100, round(($inscritos / $cupoMaximo) * 100, 1));
                  $yaInscrito = in_array($evento->id_evento, $eventosInscritosIds ?? []);
                  $sinCupo = $cuposRestantes === 0 || strtolower((string) $evento->estado) !== 'activo';
                  $textoBusqueda = strtolower(
                    ($evento->nombre ?? '') . ' ' .
                    ($evento->descripcion ?? '') . ' ' .
                    ($evento->lugar ?? '') . ' ' .
                    ($evento->categoria->nombre ?? '') . ' ' .
                    ($evento->creador->nombre ?? '')
                  );
                @endphp

                <article
                  class="evento-card bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col justify-between overflow-hidden group"
                  data-categoria="{{ $evento->id_categoria }}"
                  data-buscar="{{ $textoBusqueda }}"
                >
                  <div class="p-space-lg flex flex-col gap-space-md">
                    <div class="flex items-start justify-between gap-space-sm">
                      <span class="inline-flex items-center px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-primary-fixed text-on-primary-fixed font-semibold uppercase">
                        {{ $evento->categoria->nombre ?? 'EVENTO ACADÉMICO' }}
                      </span>

                      <div class="flex items-center gap-space-xs">
                        @if ($yaInscrito)
                          <span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-secondary-fixed text-on-secondary-fixed-variant font-semibold">
                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                            YA INSCRITO
                          </span>
                        @endif

                        @if ($sinCupo)
                          <span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-error-container text-on-error-container font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                            {{ $cuposRestantes === 0 ? 'CUPO AGOTADO' : strtoupper($evento->estado) }}
                          </span>
                        @else
                          <span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-tertiary-fixed text-on-tertiary-fixed font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary-container animate-pulse"></span>
                            {{ strtoupper($evento->estado ?? 'ACTIVO') }}
                          </span>
                        @endif
                      </div>
                    </div>

                    <div class="flex flex-col gap-space-xs">
                      <h2 class="font-headline-md text-headline-md text-on-surface group-hover:text-primary transition-colors leading-snug">
                        {{ $evento->nombre }}
                      </h2>
                      <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">
                        {{ $evento->descripcion ?? 'Sin descripción disponible.' }}
                      </p>
                    </div>

                    <div class="flex flex-col gap-space-xs pt-space-xs font-body-md text-body-md text-on-surface-variant">
                      <div class="flex items-center gap-space-sm">
                        <span class="material-symbols-outlined text-[18px] text-outline">calendar_today</span>
                        <span>{{ \Carbon\Carbon::parse($evento->fecha)->translatedFormat('d M Y') }}</span>
                      </div>
                      <div class="flex items-center gap-space-sm">
                        <span class="material-symbols-outlined text-[18px] text-outline">schedule</span>
                        <span>{{ \Carbon\Carbon::parse($evento->hora)->format('H:i') }} hrs</span>
                      </div>
                      <div class="flex items-center gap-space-sm">
                        <span class="material-symbols-outlined text-[18px] text-outline">location_on</span>
                        <span class="truncate">{{ $evento->lugar }}</span>
                      </div>
                    </div>
                  </div>

                  <div class="px-space-lg pb-space-lg pt-0 flex flex-col gap-space-md">
                    <div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col gap-space-xs">
                      <div class="flex items-center justify-between font-label-sm text-label-sm">
                        <span class="text-on-surface-variant">Cupos: {{ $inscritos }} de {{ $evento->cupo_maximo }} inscritos</span>
                        @if ($cuposRestantes === 0)
                          <span class="text-error font-semibold">Aforo completo</span>
                        @elseif ($cuposRestantes <= 10)
                          <span class="text-error font-semibold flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">warning</span>
                            ¡Últimos {{ $cuposRestantes }} {{ $cuposRestantes === 1 ? 'cupo disponible' : 'cupos disponibles' }}!
                          </span>
                        @else
                          <span class="text-secondary font-semibold">{{ $cuposRestantes }} {{ $cuposRestantes === 1 ? 'cupo disponible' : 'cupos disponibles' }}</span>
                        @endif
                      </div>
                      <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="{{ $porcentaje }}" class="w-full h-2 bg-surface-container-highest rounded-full overflow-hidden" role="progressbar">
                        <div class="evento-barra-progreso h-full {{ $cuposRestantes === 0 ? 'bg-error' : 'bg-secondary' }} rounded-full" data-porcentaje="{{ $porcentaje }}"></div>
                      </div>
                    </div>

                    <a class="h-11 w-full {{ ($sinCupo || $yaInscrito) ? 'bg-surface-container-lowest hover:bg-surface-container-high text-primary-container border border-outline-variant/40' : 'bg-primary-container hover:bg-primary text-on-primary' }} rounded-lg font-label-md text-label-md flex items-center justify-center gap-space-sm shadow-sm hover:shadow transition-all focus:outline-none focus:shadow-[0_0_0_2px_#1e3a8a]" href="{{ route('eventos.show', $evento->id_evento) }}">
                      <span>{{ $yaInscrito ? 'Ver detalle de mi evento' : 'Ver detalle' }}</span>
                      <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                  </div>
                </article>
              @endforeach
            </div>
          @endif

          <!-- Institutional Notice Banner -->
          <section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
            <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center flex-shrink-0 text-primary-container">
              <span class="material-symbols-outlined text-[24px]">verified</span>
            </div>
            <div class="flex flex-col gap-0.5">
              <span class="font-label-md text-label-md text-on-surface font-semibold">Certificación con Validez Oficial</span>
              <span class="font-body-sm text-body-sm text-on-surface-variant">
                La asistencia a los eventos verificados genera constancia digital automática firmada con sello institucional disponible en la pestaña Certificados.
              </span>
            </div>
          </section>
        </div>
      </div>
    </main>
  </div>

  <script src="{{ asset('js/estudiante.js') }}"></script>
</body>
</html>