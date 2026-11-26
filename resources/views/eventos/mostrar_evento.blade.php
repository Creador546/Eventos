<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="web_dashboard" name="shell-type">
  <title>{{ $evento->nombre }} - Detalle del Evento</title>

  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;family=Plus+Jakarta+Sans:wght@100..900&amp;display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/estudiante.css') }}">
  <link rel="stylesheet" href="{{ asset('css/mostrar_evento.css') }}">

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
        <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-md transition-colors bg-primary-container text-on-primary shadow-sm" href="{{ route('estudiante.dashboard') }}">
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
    <main class="w-full min-h-screen pt-16 bg-surface min-h-[calc(100vh-4rem)]">
      <div class="flex flex-col w-full">
        @php
          $inscritos =$evento->inscritos_count ?? 0;
          $cupoMaximo = max(1, (int)$evento->cupo_maximo);
          $cuposRestantes = max(0, (int)$evento->cupo_maximo - $inscritos);$porcentaje = min(100, round(($inscritos / $cupoMaximo) * 100, 1));
          $estadoEvento = strtolower(trim((string)$evento->estado));
          $puedeInscribirse =$cuposRestantes > 0 && $estadoEvento === 'activo';$inscripcionUsuario = $evento->inscripciones->first(function ($item) {
              return (int) $item->id_usuario === (int) auth()->id()
                  && strtolower(trim((string) $item->estado)) === 'inscrito';
          });
        @endphp

        <div class="p-space-lg max-w-7xl mx-auto w-full">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm mb-space-lg">
            <nav aria-label="Ruta de navegación" class="flex items-center gap-space-xs text-body-sm font-body-sm text-outline">
              <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('estudiante.dashboard') }}">
                <span class="material-symbols-outlined text-[16px]">school</span>
                <span>Portal Estudiantil</span>
              </a>
              <span class="material-symbols-outlined text-[14px]">chevron_right</span>
              <a class="hover:text-primary transition-colors" href="{{ route('estudiante.dashboard') }}">Eventos Disponibles</a>
              <span class="material-symbols-outlined text-[14px]">chevron_right</span>
              <span class="text-on-surface font-semibold truncate max-w-xs sm:max-w-md">{{ $evento->nombre }}</span>
            </nav>
            <a class="inline-flex items-center gap-space-xs text-primary font-label-md text-label-md hover:text-secondary transition-colors group" href="{{ route('estudiante.dashboard') }}">
              <span class="material-symbols-outlined text-[18px] group-hover:-translate-x-0.5 transition-transform">arrow_back</span>
              <span>Volver a Eventos Disponibles</span>
            </a>
          </div>

          @if (session('success'))
            <div class="bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-md mb-space-lg font-label-md">
              {{ session('success') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="bg-error-container text-on-error-container rounded-xl p-space-md mb-space-lg font-label-md">
              {{ $errors->first() }}
            </div>
          @endif

          <section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm mb-space-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-primary-fixed/30 via-tertiary-fixed/20 to-transparent rounded-full blur-3xl pointer-events-none -mr-20 -mt-20"></div>
            <div class="relative z-10 flex flex-col gap-space-md">
              <div class="flex flex-wrap items-center gap-space-sm">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-caption font-caption bg-secondary-fixed text-on-secondary-fixed tracking-wider uppercase font-semibold">
                  <span class="material-symbols-outlined text-[14px]">category</span>
                  {{ $evento->categoria->nombre ?? 'Evento Académico' }}
                </span>

                @if ($puedeInscribirse)
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-caption font-caption bg-tertiary-fixed text-on-tertiary-fixed font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-tertiary-container animate-pulse"></span>
                    {{ strtoupper($evento->estado) }} / Inscripciones Abiertas
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-caption font-caption bg-error-container text-on-error-container font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                    {{ $cuposRestantes === 0 ? 'CUPO AGOTADO' : strtoupper($evento->estado) }}
                  </span>
                @endif

                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-caption font-caption bg-surface-container-high text-outline">
                  Folio: EVT-{{ str_pad($evento->id_evento, 4, '0', STR_PAD_LEFT) }}
                </span>
              </div>

              <div class="flex flex-col gap-space-xs">
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight leading-tight">
                  {{ $evento->nombre }}
                </h1>
                <p class="text-body-lg font-body-lg text-on-surface-variant flex items-center gap-space-xs flex-wrap">
                  <span class="inline-flex items-center gap-1 font-semibold text-on-surface">
                    <span class="material-symbols-outlined text-[18px] text-primary">account_balance</span>
                    {{ $evento->creador->nombre ?? 'Coordinación Académica' }}
                  </span>
                  <span class="text-outline">•</span>
                  <span>Plataforma Institucional de Eventos Académicos</span>
                </p>
              </div>

              <div class="grid grid-cols-2 sm:grid-cols-4 gap-space-md pt-space-sm mt-space-xs bg-surface-container-low p-space-md rounded-lg">
                <div class="flex items-center gap-space-sm">
                  <div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                  </div>
                  <div>
                    <div class="text-caption font-caption text-outline uppercase tracking-wider">Fecha</div>
                    <div class="text-label-md font-label-md text-on-surface">{{ \Carbon\Carbon::parse($evento->fecha)->translatedFormat('d M Y') }}</div>
                  </div>
                </div>
                <div class="flex items-center gap-space-sm">
                  <div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">schedule</span>
                  </div>
                  <div>
                    <div class="text-caption font-caption text-outline uppercase tracking-wider">Horario</div>
                    <div class="text-label-md font-label-md text-on-surface">{{ \Carbon\Carbon::parse($evento->hora)->format('H:i') }} hrs</div>
                  </div>
                </div>
                <div class="flex items-center gap-space-sm">
                  <div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">pin_drop</span>
                  </div>
                  <div>
                    <div class="text-caption font-caption text-outline uppercase tracking-wider">Lugar</div>
                    <div class="text-label-md font-label-md text-on-surface truncate">{{ $evento->lugar }}</div>
                  </div>
                </div>
                <div class="flex items-center gap-space-sm">
                  <div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">badge</span>
                  </div>
                  <div>
                    <div class="text-caption font-caption text-outline uppercase tracking-wider">Categoría</div>
                    <div class="text-label-md font-label-md text-on-surface truncate">{{ $evento->categoria->nombre ?? 'General' }}</div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
            <div class="lg:col-span-7 flex flex-col gap-space-md">
              <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center gap-space-sm">
                  <div class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                  </div>
                  <h2 class="text-headline-md font-headline-md text-primary tracking-tight text-[18px]">Sobre el Evento</h2>
                </div>
                <p class="text-body-md font-body-md text-on-surface-variant leading-relaxed">
                  {{ $evento->descripcion ?? 'Sin descripción disponible para este evento académico.' }}
                </p>
                <div class="grid grid-cols-1 gap-space-sm pt-space-xs sm:grid-cols-3">
                  <div class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg">
                    <span class="material-symbols-outlined text-primary text-[22px]">calendar_month</span>
                    <div>
                      <div class="text-caption font-caption text-outline uppercase tracking-wider">Fecha</div>
                      <div class="text-label-md font-label-md text-on-surface font-semibold">{{ \Carbon\Carbon::parse($evento->fecha)->translatedFormat('d M Y') }}</div>
                    </div>
                  </div>
                  <div class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg">
                    <span class="material-symbols-outlined text-primary text-[22px]">schedule</span>
                    <div>
                      <div class="text-caption font-caption text-outline uppercase tracking-wider">Horario</div>
                      <div class="text-label-md font-label-md text-on-surface font-semibold">{{ \Carbon\Carbon::parse($evento->hora)->format('H:i') }} hrs</div>
                    </div>
                  </div>
                  <div class="flex items-center gap-space-sm p-space-sm bg-surface-container-low rounded-lg">
                    <span class="material-symbols-outlined text-primary text-[22px]">location_on</span>
                    <div>
                      <div class="text-caption font-caption text-outline uppercase tracking-wider">Lugar</div>
                      <div class="text-label-md font-label-md text-on-surface font-semibold truncate">{{ $evento->lugar }}</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <aside class="lg:col-span-5 flex flex-col gap-space-md">
              <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center justify-between pb-space-xs">
                  <h2 class="text-headline-md font-headline-md text-primary tracking-tight text-[18px]">Inscripción y Aforo</h2>
                  <span class="material-symbols-outlined text-primary text-[22px]">event_seat</span>
                </div>

                <div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
                  <div class="flex justify-between items-center text-label-md font-label-md">
                    <span class="text-on-surface font-semibold">Disponibilidad de Aforo</span>
                    <span class="font-bold text-primary">{{ $cuposRestantes }} {{ $cuposRestantes === 1 ? 'cupo disponible' : 'cupos disponibles' }} de {{$evento->cupo_maximo }}</span>
                  </div>
                  <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                    <div class="evento-barra-progreso {{ $cuposRestantes === 0 ? 'bg-error' : 'bg-primary-container' }} h-full rounded-full" data-porcentaje="{{ $porcentaje }}"></div>
                  </div>
                  <div class="flex justify-between text-caption font-caption text-outline">
                    <span>{{ $inscritos }} {{$inscritos === 1 ? 'confirmado' : 'confirmados' }}</span>
                    @if ($cuposRestantes === 0)
                      <span class="text-error font-medium">Aforo completo</span>
                    @elseif ($cuposRestantes <= 10)
                      <span class="text-error font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">alarm</span> Próximo a agotarse
                      </span>
                    @else
                      <span class="text-secondary font-medium">Cupos habilitados</span>
                    @endif
                  </div>
                </div>

                <div class="flex items-center gap-space-xs px-space-sm py-1.5 rounded-lg bg-surface-container-high text-caption font-caption text-on-surface-variant">
                  <span class="material-symbols-outlined text-[16px] text-tertiary-container">check_circle</span>
                  <span>Inscripciones abiertas para estudiantes regulares con matrícula activa.</span>
                </div>

                <div class="flex flex-col gap-space-xs" id="registration-action-area">
                  @if ($inscripcionUsuario)
                    <div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-tertiary-fixed/30 text-on-tertiary-fixed">
                      <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-tertiary-container text-[20px]">check_circle</span>
                        <span class="font-bold text-label-md text-primary">¡Ya estás inscrito!</span>
                      </div>
                      <div class="text-caption font-caption text-on-surface-variant">
                        Folio de inscripción: <strong class="text-on-surface">INS-{{ str_pad($inscripcionUsuario->id_inscripcion, 4, '0', STR_PAD_LEFT) }}</strong> • Estado: {{ $inscripcionUsuario->estado }}
                      </div>
                    </div>
                  @elseif ($puedeInscribirse)
                    <form action="{{ route('inscripciones.store', $evento->id_evento) }}" method="POST">
                      @csrf
                      <button class="w-full h-11 bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-semibold rounded-lg shadow-sm hover:shadow transition-all flex items-center justify-center gap-space-xs cursor-pointer" id="btn-register" type="submit">
                        <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                        <span>Inscribirme al Evento</span>
                      </button>
                    </form>
                  @else
                    <button class="w-full h-11 bg-surface-container-high text-outline font-label-md text-label-md font-semibold rounded-lg flex items-center justify-center gap-space-xs cursor-not-allowed" disabled type="button">
                      <span class="material-symbols-outlined text-[20px]">block</span>
                      <span>Inscripciones no disponibles</span>
                    </button>
                  @endif
                </div>

                <div class="border-t border-outline-variant/40 pt-space-xs flex items-center justify-between text-caption font-caption text-outline">
                  <span>Costo: <strong class="text-primary font-medium">100% Subvencionado</strong></span>
                  <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">verified_user</span> Acreditación oficial</span>
                </div>
              </div>
            </aside>
          </div>

          <div class="mt-space-md pt-space-md border-t border-outline-variant/