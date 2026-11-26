<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="web_dashboard" name="shell-type">
  <title>Mis Inscripciones - Plataforma de Eventos Académicos</title>

  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/estudiante.css') }}">
  <link rel="stylesheet" href="{{ asset('css/inscripciones.css') }}">

  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "inverse-primary": "#b6c4ff",
            "surface-container-lowest": "#ffffff",
            "background": "#f7f9fb",
            "on-tertiary-fixed": "#00201d",
            "tertiary": "#00312c",
            "secondary-fixed-dim": "#adc6ff",
            "on-secondary-fixed-variant": "#004395",
            "on-tertiary": "#ffffff",
            "on-error-container": "#93000a",
            "surface": "#f7f9fb",
            "primary-fixed-dim": "#b6c4ff",
            "on-surface-variant": "#444651",
            "on-primary-fixed-variant": "#264191",
            "on-secondary-fixed": "#001a42",
            "error": "#ba1a1a",
            "inverse-on-surface": "#eff1f3",
            "outline": "#757682",
            "tertiary-container": "#004942",
            "on-secondary": "#ffffff",
            "surface-tint": "#4059aa",
            "on-secondary-container": "#fefcff",
            "primary-fixed": "#dce1ff",
            "on-surface": "#191c1e",
            "inverse-surface": "#2d3133",
            "surface-bright": "#f7f9fb",
            "secondary": "#0058be",
            "secondary-container": "#2170e4",
            "primary-container": "#1e3a8a",
            "surface-container": "#eceef0",
            "surface-dim": "#d8dadc",
            "surface-container-high": "#e6e8ea",
            "on-tertiary-container": "#4ebdb0",
            "surface-container-highest": "#e0e3e5",
            "on-primary-container": "#90a8ff",
            "on-background": "#191c1e",
            "outline-variant": "#c5c5d3",
            "primary": "#00236f",
            "on-error": "#ffffff",
            "on-primary": "#ffffff",
            "error-container": "#ffdad6",
            "surface-variant": "#e0e3e5",
            "tertiary-fixed": "#89f5e7",
            "tertiary-fixed-dim": "#6bd8cb",
            "on-primary-fixed": "#00164e",
            "surface-container-low": "#f2f4f6",
            "secondary-fixed": "#d8e2ff",
            "on-tertiary-fixed-variant": "#005049"
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          spacing: {
            "space-xs": "0.25rem",
            "space-md": "1rem",
            "space-sm": "0.5rem",
            "margin": "2rem",
            "space-lg": "1.5rem",
            "space-xl": "2.5rem",
            "gutter": "1.5rem"
          },
          fontFamily: {
            "body-md": ["Inter"],
            "headline-md": ["Plus Jakarta Sans"],
            "label-sm": ["Inter"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "caption": ["Inter"],
            "body-lg": ["Inter"],
            "headline-lg": ["Plus Jakarta Sans"],
            "label-md": ["Inter"]
          },
          fontSize: {
            "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
            "headline-md": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
            "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "600" }],
            "headline-lg-mobile": ["24px", { lineHeight: "32px", letterSpacing: "-0.015em", fontWeight: "700" }],
            "body-sm": ["12px", { lineHeight: "16px", fontWeight: "400" }],
            "caption": ["11px", { lineHeight: "14px", letterSpacing: "0.04em", fontWeight: "500" }],
            "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
            "headline-lg": ["30px", { lineHeight: "38px", letterSpacing: "-0.02em", fontWeight: "700" }],
            "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface min-h-screen">
  <header class="fixed top-0 left-0 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex items-center justify-between px-gutter">
    <div class="flex items-center gap-space-md">
      <button aria-label="Colapsar menú lateral" class="p-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors flex items-center justify-center" type="button">
        <span class="material-symbols-outlined text-[24px]">menu</span>
      </button>
      <div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary shadow-sm">
        <span class="material-symbols-outlined text-[20px]">account_balance</span>
      </div>
      <span class="font-headline-md text-headline-md text-primary tracking-tight">Plataforma de Eventos Académicos</span>
    </div>

    <div class="flex items-center gap-space-lg">
      <div class="flex items-center gap-space-sm pl-space-md">
        <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
        </div>
        <div class="flex flex-col text-left">
          <span class="font-label-md text-label-md text-on-surface leading-tight">{{ auth()->user()->nombre ?? 'Estudiante' }}</span>
          <span class="font-caption text-caption text-secondary font-semibold uppercase tracking-wider">Estudiante</span>
        </div>
      </div>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/20 transition-colors font-label-md text-label-md cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">logout</span>
          <span>Cerrar sesión</span>
        </button>
      </form>
    </div>
  </header>

  <aside class="fixed left-0 top-16 bottom-0 w-64 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex flex-col justify-between py-space-lg px-space-md overflow-y-auto">
    <div class="flex flex-col gap-space-md">
      <div class="px-space-sm pt-space-xs">
        <span class="font-caption text-caption text-outline font-semibold tracking-wider uppercase">Navegación Alumno</span>
      </div>
      <nav class="flex flex-col gap-space-xs">
        <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all font-label-md text-label-md" href="{{ route('estudiante.dashboard') }}">
          <span class="material-symbols-outlined text-[20px]">calendar_month</span>
          <span>Eventos Disponibles</span>
        </a>
        <a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-all bg-primary-container text-on-primary font-semibold shadow-sm" href="{{ route('inscripciones.index') }}">
          <span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
          <span>Mis Inscripciones</span>
        </a>
        <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all font-label-md text-label-md" href="{{ route('certificados.index') }}">
          <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
          <span>Certificados</span>
        </a>
      </nav>
    </div>
    <div class="px-space-sm pt-space-md flex flex-col gap-space-xs border-t border-surface-container-high">
      <div class="flex items-center gap-space-xs text-on-surface-variant font-caption text-caption">
        <span class="material-symbols-outlined text-[14px] text-tertiary-container">verified_user</span>
        <span>Portal Oficial Verificado</span>
      </div>
      <span class="font-caption text-caption text-outline">Soporte Estudiantil v2.4</span>
    </div>
  </aside>

  <div id="main-content-wrapper" class="pl-64 flex flex-col min-h-screen">
    <main class="flex-1 w-full pt-16 bg-surface px-space-xl py-space-lg">
      <div class="flex flex-col w-full">
        <!-- Top Academic Context Header & Breadcrumb -->
        <div class="flex flex-col gap-space-sm mb-space-lg">
          <nav class="flex items-center gap-space-xs text-on-surface-variant font-caption text-caption tracking-wide">
            <a href="{{ route('estudiante.dashboard') }}" class="hover:text-primary transition-colors">Portal Estudiantil</a>
            <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
            <span class="text-primary font-semibold">Mis Inscripciones y Certificados</span>
          </nav>

          <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
            <div class="flex flex-col">
              <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Mi Actividad Académica</h1>
              <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-space-xs">
                Consulta el estado de tus eventos inscritos y descarga las constancias de acreditación obtenidas.
              </p>
            </div>

            <div class="flex items-center gap-space-sm self-start md:self-auto bg-surface-container-lowest px-space-md py-space-xs rounded-xl shadow-sm">
              <span class="material-symbols-outlined text-secondary text-[20px]">school</span>
              <div class="flex flex-col text-left">
                <span class="font-caption text-caption text-outline">Expediente de Alumno</span>
                <span class="font-label-sm text-label-sm text-on-surface font-semibold">ALU-{{ str_pad(auth()->id() ?? 0, 5, '0', STR_PAD_LEFT) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 1: MIS INSCRIPCIONES -->
        <section class="flex flex-col gap-space-md mb-space-xl">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
            <div class="flex items-center gap-space-sm">
              <h2 class="font-headline-md text-headline-md text-primary">Mis inscripciones</h2>
              <span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm">
                {{ $inscripciones->count() }} {{ $inscripciones->count() === 1 ? 'evento registrado' : 'eventos registrados' }}
              </span>
            </div>
          </div>

          <p class="font-body-md text-body-md text-on-surface-variant max-w-4xl -mt-space-xs">
            Eventos a los que te encuentras registrado actualmente. Recuerda asistir puntualmente para acreditar tu certificación.
          </p>

          <div class="flex flex-col gap-space-md mt-space-xs">
            @forelse ($inscripciones as $inscripcion)
              @php
                $evento = $inscripcion->evento;
              @endphp
              <article class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-space-md">
                  <div class="flex flex-col gap-space-xs flex-1">
                    <div class="flex flex-wrap items-center gap-space-xs">
                      <span class="inline-flex items-center px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-secondary-fixed text-on-secondary-fixed-variant uppercase tracking-wider">
                        {{ $evento->categoria->nombre ?? 'Evento Académico' }}
                      </span>
                      <span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-tertiary-container text-on-tertiary">
                        <span class="w-1.5 h-1.5 rounded-full bg-tertiary-fixed"></span>
                        {{ $inscripcion->estado }}
                      </span>
                      <span class="font-caption text-caption text-outline ml-auto lg:ml-space-sm">
                        Folio: INS-{{ str_pad($inscripcion->id_inscripcion, 4, '0', STR_PAD_LEFT) }}
                      </span>
                    </div>

                    <h3 class="font-headline-md text-headline-md text-on-surface mt-space-xs">
                      {{ $evento->nombre ?? 'Evento académico' }}
                    </h3>
                  </div>

                  <div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end justify-between gap-space-xs shrink-0">
                    <button
                      type="button"
                      class="btn-abrir-cancelacion inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-high text-error hover:bg-error-container hover:text-on-error-container transition-all font-label-md text-label-md cursor-pointer"
                      data-inscripcion-id="{{ $inscripcion->id_inscripcion }}"
                      data-evento-nombre="{{ $evento->nombre ?? 'Evento académico' }}"
                    >
                      <span class="material-symbols-outlined text-[18px]">close</span>
                      <span>Cancelar inscripción</span>
                    </button>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md pt-space-xs bg-surface-container-low rounded-lg p-space-md">
                  <div class="flex items-center gap-space-sm">
                    <div class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shrink-0 shadow-sm">
                      <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-caption text-caption text-outline uppercase tracking-wider">Fecha</span>
                      <span class="font-body-md text-body-md text-on-surface font-medium">
                        {{ $evento && $evento->fecha ? \Carbon\Carbon::parse($evento->fecha)->translatedFormat('d M Y') : 'Por confirmar' }}
                      </span>
                    </div>
                  </div>

                  <div class="flex items-center gap-space-sm">
                    <div class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shrink-0 shadow-sm">
                      <span class="material-symbols-outlined text-[20px]">schedule</span>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-caption text-caption text-outline uppercase tracking-wider">Horario</span>
                      <span class="font-body-md text-body-md text-on-surface font-medium">
                        {{ $evento && $evento->hora ? \Carbon\Carbon::parse($evento->hora)->format('H:i') . ' hrs' : 'Por confirmar' }}
                      </span>
                    </div>
                  </div>

                  <div class="flex items-center gap-space-sm">
                    <div class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shrink-0 shadow-sm">
                      <span class="material-symbols-outlined text-[20px]">pin_drop</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                      <span class="font-caption text-caption text-outline uppercase tracking-wider">Ubicación</span>
                      <span class="font-body-md text-body-md text-on-surface font-medium truncate">
                        {{ $evento->lugar ?? 'Por confirmar' }}
                      </span>
                    </div>
                  </div>

                  <div class="flex items-center gap-space-sm">
                    <div class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shrink-0 shadow-sm">
                      <span class="material-symbols-outlined text-[20px]">event_available</span>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-caption text-caption text-outline uppercase tracking-wider">Registrado el</span>
                      <span class="font-body-md text-body-md text-on-surface font-medium">
                        {{ $inscripcion->fecha_inscripcion ? \Carbon\Carbon::parse($inscripcion->fecha_inscripcion)->translatedFormat('d M Y') : 'Hoy' }}
                      </span>
                    </div>
                  </div>
                </div>

                @if ($evento)
                  <div>
                    <a href="{{ route('eventos.show', $evento->id_evento) }}" class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary hover:text-secondary transition-colors">
                      <span>Ver detalle del evento</span>
                      <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                  </div>
                @endif
              </article>
            @empty
              <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col items-start gap-space-sm">
                <p class="font-body-md text-body-md text-on-surface-variant">
                  Aún no tienes inscripciones registradas en eventos académicos.
                </p>
                <a href="{{ route('estudiante.dashboard') }}" class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-md text-label-md">
                  <span class="material-symbols-outlined text-[18px]">event_available</span>
                  <span>Explorar eventos disponibles</span>
                </a>
              </div>
            @endforelse
          </div>
        </section>

        <!-- SECTION 2: MIS CERTIFICADOS -->
        <section class="flex flex-col gap-space-md pb-space-lg">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
            <div class="flex items-center gap-space-sm">
              <h2 class="font-headline-md text-headline-md text-primary">Mis certificados</h2>
              <span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm">
                2 certificados emitidos
              </span>
            </div>
          </div>

          <p class="font-body-md text-body-md text-on-surface-variant max-w-4xl -mt-space-xs">
            Acreditaciones oficiales generadas con firma digital institucional tras haber completado satisfactoriamente el evento.
          </p>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-md mt-space-xs">
            <article class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col justify-between gap-space-lg hover:shadow-md transition-shadow relative overflow-hidden">
              <div class="absolute -right-4 -bottom-4 text-surface-container-high/40 pointer-events-none">
                <span class="material-symbols-outlined text-[140px] leading-none select-none">verified_user</span>
              </div>
              <div class="flex flex-col gap-space-sm relative z-10">
                <div class="flex flex-wrap items-center justify-between gap-space-xs">
                  <span class="inline-flex items-center px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-surface-container-high text-on-surface-variant uppercase tracking-wider">
                    Jornadas
                  </span>
                  <span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-tertiary-container text-on-tertiary">
                    <span class="material-symbols-outlined text-[14px]">check_circle</span>
                    Asistencia Verificada &amp; Aprobado
                  </span>
                </div>
                <h3 class="font-headline-md text-headline-md text-on-surface mt-space-xs">
                  Jornadas de Innovación Tecnológica y Emprendimiento Digital 2024
                </h3>
                <section class="flex flex-col gap-space-md pb-space-lg">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
    <div class="flex items-center gap-space-sm">
      <h2 class="font-headline-md text-headline-md text-primary">Mis certificados</h2>
      <span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm">
        {{ $certificados->count() }} {{ $certificados->count() === 1 ? 'certificado emitido' : 'certificados emitidos' }}
      </span>
    </div>
  </div>

  <p class="font-body-md text-body-md text-on-surface-variant max-w-4xl -mt-space-xs">
    Acreditaciones oficiales generadas tras haber completado satisfactoriamente el evento.
  </p>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-md mt-space-xs">
    @forelse ($certificados as $certificado)
      @php
        $inscripcion = $certificado->asistencia?->inscripcion;
        $evento = $inscripcion?->evento;
      @endphp
      <article class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col justify-between gap-space-lg hover:shadow-md transition-shadow relative overflow-hidden">
        <div class="absolute -right-4 -bottom-4 text-surface-container-high/40 pointer-events-none">
          <span class="material-symbols-outlined text-[140px] leading-none select-none">verified_user</span>
        </div>

        <div class="flex flex-col gap-space-sm relative z-10">
          <div class="flex flex-wrap items-center justify-between gap-space-xs">
            <span class="inline-flex items-center px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-surface-container-high text-on-surface-variant uppercase tracking-wider">
              {{ $evento->categoria->nombre ?? 'Evento Académico' }}
            </span>
            <span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-tertiary-container text-on-tertiary">
              <span class="material-symbols-outlined text-[14px]">check_circle</span>
              Asistencia Verificada
            </span>
          </div>

          <h3 class="font-headline-md text-headline-md text-on-surface mt-space-xs">
            {{ $evento->nombre ?? 'Evento académico' }}
          </h3>

          <div class="flex items-center justify-between font-caption text-caption text-outline bg-surface-container-low rounded-lg p-space-md">
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">event_available</span>
              Emitido el {{ $certificado->fecha_emision ? \Carbon\Carbon::parse($certificado->fecha_emision)->translatedFormat('d M Y') : 'N/D' }}
            </span>
            <span class="text-tertiary-container font-medium">Acreditado</span>
          </div>

          <div class="flex items-center gap-space-xs py-space-xs px-space-sm rounded bg-surface-container text-on-surface-variant font-caption text-caption">
            <span class="material-symbols-outlined text-[16px] text-secondary">workspace_premium</span>
            <span class="font-medium">Certificado Nº CERT-{{ str_pad($certificado->id_certificado, 5, '0', STR_PAD_LEFT) }}</span>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-space-sm pt-space-xs relative z-10">
          <a
            href="{{ route('certificados.descargar', $certificado->id_certificado) }}"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-colors font-label-md text-label-md shadow-sm"
          >
            <span class="material-symbols-outlined text-[18px]">download</span>
            <span>Descargar PDF</span>
          </a>
        </div>
      </article>
    @empty
      <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm col-span-full">
        <p class="font-body-md text-body-md text-on-surface-variant">
          Aún no tienes certificados emitidos.
        </p>
           </div>
        @endforelse
         </div>
        </section>
                <div class="flex items-center gap-space-xs py-space-xs px-space-sm rounded bg-surface-container text-on-surface-variant font-caption text-caption">
                  <span class="material-symbols-outlined text-[16px] text-secondary">workspace_premium</span>
                  <span class="font-medium">Certificado Nº CERT-2024-8841-TECH • Validez oficial Red Universitaria</span>
                </div>
              </div>
              <div class="flex flex-col sm:flex-row items-center gap-space-sm pt-space-xs relative z-10">
                <a href="#" data-certificado="CERT-2024-8841-TECH" class="btn-descargar-certificado w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-colors font-label-md text-label-md shadow-sm">
                  <span class="material-symbols-outlined text-[18px]">download</span>
                  <span>Descargar PDF</span>
                </a>
              </div>
            </article>

            <article class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col justify-between gap-space-lg hover:shadow-md transition-shadow relative overflow-hidden">
              <div class="absolute -right-4 -bottom-4 text-surface-container-high/40 pointer-events-none">
                <span class="material-symbols-outlined text-[140px] leading-none select-none">verified_user</span>
              </div>
              <div class="flex flex-col gap-space-sm relative z-10">
                <div class="flex flex-wrap items-center justify-between gap-space-xs">
                  <span class="inline-flex items-center px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-surface-container-high text-on-surface-variant uppercase tracking-wider">
                    Conferencia
                  </span>
                  <span class="inline-flex items-center gap-1 px-space-sm py-0.5 rounded font-label-sm text-label-sm bg-tertiary-container text-on-tertiary">
                    <span class="material-symbols-outlined text-[14px]">check_circle</span>
                    Asistencia Verificada &amp; Aprobado
                  </span>
                </div>
                <h3 class="font-headline-md text-headline-md text-on-surface mt-space-xs">
                  Conferencia Magistral: Desafíos del Derecho Digital y Protección de Datos
                </h3>
                <div class="flex flex-col gap-space-xs bg-surface-container-low rounded-lg p-space-md mt-space-xs">
                  <div class="flex justify-between items-center text-on-surface font-body-sm text-body-sm">
                    <span class="font-medium text-on-surface-variant">Asistencia confirmada</span>
                    <span class="font-semibold text-tertiary-container">90% (8 de 8 horas lectivas)</span>
                  </div>
                  <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                    <div class="bg-tertiary-container h-full rounded-full cert-progreso-90"></div>
                  </div>
                  <div class="flex items-center justify-between font-caption text-caption text-outline mt-space-xs">
                    <span class="flex items-center gap-1">
                      <span class="material-symbols-outlined text-[14px]">event_available</span>
                      Finalizado el 28 Oct 2024
                    </span>
                    <span class="text-tertiary-container font-medium">Requisito acreditado</span>
                  </div>
                </div>
                <div class="flex items-center gap-space-xs py-space-xs px-space-sm rounded bg-surface-container text-on-surface-variant font-caption text-caption">
                  <span class="material-symbols-outlined text-[16px] text-secondary">workspace_premium</span>
                  <span class="font-medium">Certificado Nº CERT-2024-6310-DIR • Firma Electrónica Avanzada</span>
                </div>
              </div>
              <div class="flex flex-col sm:flex-row items-center gap-space-sm pt-space-xs relative z-10">
                <a href="#" data-certificado="CERT-2024-6310-DIR" class="btn-descargar-certificado w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-colors font-label-md text-label-md shadow-sm">
                  <span class="material-symbols-outlined text-[18px]">download</span>
                  <span>Descargar PDF</span>
                </a>
              </div>
            </article>
          </div>
        </section>

        <!-- Modal de confirmación con formulario nativo -->
        
<div class="fixed inset-0 bg-inverse-surface/40 backdrop-blur-sm z-50 hidden items-center justify-center p-space-md" id="actionModal">
  <form
    id="formCancelarInscripcion"
    action="{{ route('inscripciones.destroy', 0) }}"
    data-base-action="{{ url('inscripciones') }}"
    method="POST"
    class="bg-surface-container-lowest rounded-xl shadow-xl max-w-md w-full p-space-lg flex flex-col gap-space-md"
  >
    @csrf
    @method('DELETE')

    <div class="flex items-center gap-space-sm text-error">
      <div class="w-10 h-10 rounded-full bg-error-container/40 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[24px]">warning</span>
      </div>
      <h4 class="font-headline-md text-headline-md text-on-surface">Confirmar Cancelación</h4>
    </div>
    <p class="font-body-md text-body-md text-on-surface-variant" id="modalDescription">
      ¿Estás seguro de que deseas cancelar tu registro para este evento académico?
    </p>
    <div class="p-space-sm rounded-lg bg-surface-container-low text-on-surface-variant font-caption text-caption flex items-start gap-space-xs">
      <span class="material-symbols-outlined text-[16px] text-outline shrink-0 mt-0.5">help</span>
      <span>Al cancelar, tu lugar será liberado para otros estudiantes.</span>
    </div>
    <div class="flex justify-end items-center gap-space-sm pt-space-xs">
      <button id="btn-cancelar-modal" type="button" class="px-space-md py-space-xs rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-colors cursor-pointer">
        Mantener mi cupo
      </button>
      <button id="btn-confirmar-cancelacion" type="submit" class="px-space-md py-space-xs rounded-lg font-label-md text-label-md bg-error text-on-error hover:bg-error/90 transition-colors shadow-sm cursor-pointer">
        Sí, cancelar registro
      </button>
    </div>
  </form>
</div>

        <!-- Notification Banner -->
        <div class="fixed bottom-6 right-6 z-50 transform translate-y-12 opacity-0 transition-all duration-300 pointer-events-none" id="toastNotification">
          <div class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg shadow-xl bg-inverse-surface text-inverse-on-surface font-body-md text-body-md">
            <span class="material-symbols-outlined text-tertiary-fixed text-[20px]" id="toastIcon">check_circle</span>
            <span id="toastMessage">Operación realizada exitosamente</span>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="{{ asset('js/inscripciones.js') }}"></script>
</body>
</html>