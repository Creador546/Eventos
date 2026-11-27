<!DOCTYPE html>
<html lang="es">
<head>
  
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="web_dashboard" name="shell-type">
  <link rel="stylesheet" href="{{ asset('css/asistencia-control.css') }}">
  <title>Control de Asistencia e Inscritos - Plataforma de Eventos Académicos</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-eventos.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "outline-variant": "#c5c5d3",
            "surface-container-high": "#e6e8ea",
            "outline": "#757682",
            "on-tertiary": "#ffffff",
            "on-primary": "#ffffff",
            "primary-fixed-dim": "#b6c4ff",
            "on-tertiary-container": "#4ebdb0",
            "background": "#f7f9fb",
            "on-background": "#191c1e",
            "primary": "#00236f",
            "surface-container-lowest": "#ffffff",
            "on-secondary": "#ffffff",
            "inverse-surface": "#2d3133",
            "secondary-fixed": "#d8e2ff",
            "surface": "#f7f9fb",
            "inverse-on-surface": "#eff1f3",
            "on-primary-fixed-variant": "#264191",
            "on-surface": "#191c1e",
            "on-secondary-container": "#fefcff",
            "surface-container": "#eceef0",
            "tertiary-fixed": "#89f5e7",
            "on-error-container": "#93000a",
            "on-error": "#ffffff",
            "tertiary-fixed-dim": "#6bd8cb",
            "on-secondary-fixed": "#001a42",
            "secondary": "#0058be",
            "tertiary": "#00312c",
            "error-container": "#ffdad6",
            "primary-container": "#1e3a8a",
            "on-surface-variant": "#444651",
            "surface-tint": "#4059aa",
            "secondary-container": "#2170e4",
            "surface-variant": "#e0e3e5",
            "on-tertiary-fixed": "#00201d",
            "inverse-primary": "#b6c4ff",
            "surface-container-low": "#f2f4f6",
            "surface-dim": "#d8dadc",
            "on-tertiary-fixed-variant": "#005049",
            "surface-container-highest": "#e0e3e5",
            "surface-bright": "#f7f9fb",
            "error": "#ba1a1a",
            "primary-fixed": "#dce1ff",
            "secondary-fixed-dim": "#adc6ff",
            "tertiary-container": "#004942",
            "on-primary-fixed": "#00164e",
            "on-primary-container": "#90a8ff",
            "on-secondary-fixed-variant": "#004395"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "space-xl": "2.5rem",
            "space-sm": "0.5rem",
            "gutter": "1.5rem",
            "margin": "2rem",
            "space-xs": "0.25rem",
            "space-md": "1rem",
            "space-lg": "1.5rem"
          },
          "fontFamily": {
            "headline-md": ["Plus Jakarta Sans"],
            "label-md": ["Inter"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "headline-lg": ["Plus Jakarta Sans"],
            "label-sm": ["Inter"],
            "body-lg": ["Inter"],
            "body-md": ["Inter"],
            "caption": ["Inter"]
          },
          "fontSize": {
            "headline-md": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
            "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }],
            "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
            "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
            "headline-lg": ["30px", { "lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" }],
            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
            "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
            "caption": ["11px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "500" }]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">
  
@php
    $usuarioActual = auth()->user();
    $nombreAdmin = $usuarioActual?->nombre ?? $usuarioActual?->name ?? 'Carlos Adames';
    $urlPanelAdmin = \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : route('home');

    $asistencias = (isset($asistencias) && $asistencias instanceof \Illuminate\Support\Collection) ? $asistencias : collect();
    $inscripciones = (isset($inscripciones) && $inscripciones instanceof \Illuminate\Support\Collection) ? $inscripciones : collect();

    $tieneAsistenciasBd = $asistencias->isNotEmpty();
    $tieneInscripcionesBd = $inscripciones->isNotEmpty();
    $tieneFilasBd = $tieneAsistenciasBd || $tieneInscripcionesBd;

    if ($tieneAsistenciasBd) {
        $filas = $asistencias->map(function ($item, $idx) {
            $ins = $item->inscripcion;
            $usr = $ins->usuario ?? null;
            $nombre = $usr->nombre ?? $usr->name ?? 'Participante #' . ($idx + 1);
            $correo = $usr->correo ?? $usr->email ?? 'correo@universidad.edu';
            $matricula = $usr->matricula ?? ('ALU-' . str_pad((string) ($usr->id_usuario ?? $usr->id ?? ($idx + 1)), 5, '0', STR_PAD_LEFT));
            $presente = (bool) ($item->presente ?? false);
            $fechaReg = !empty($ins->fecha_inscripcion)
                ? \Carbon\Carbon::parse($ins->fecha_inscripcion)->format('d M Y, H:i') . ' hrs'
                : 'Registrado';

            $partes = preg_split('/\s+/', trim($nombre));
            $iniciales = strtoupper(mb_substr($partes[0] ?? 'U', 0, 1) . mb_substr($partes[1] ?? ($partes[0] ?? 'S'), 0, 1));

            return [
                'id_inscripcion' => $ins->id_inscripcion ?? ($idx + 1),
                'matricula' => $matricula,
                'iniciales' => $iniciales,
                'nombre' => $nombre,
                'correo' => $correo,
                'fecha_registro' => $fechaReg,
                'presente' => $presente,
                'certificado_emitido' => $presente
                    && mb_strtolower((string) ($ins->evento?->estado ?? '')) === 'finalizado'
                    && (bool) $item->certificado,
            ];
        });
    } elseif ($tieneInscripcionesBd) {
        $filas = $inscripciones->map(function ($ins, $idx) {
            $usr = $ins->usuario ?? null;
            $nombre = $usr->nombre ?? $usr->name ?? 'Participante #' . ($idx + 1);
            $correo = $usr->correo ?? $usr->email ?? 'correo@universidad.edu';
            $matricula = $usr->matricula ?? ('ALU-' . str_pad((string) ($usr->id_usuario ?? $usr->id ?? ($idx + 1)), 5, '0', STR_PAD_LEFT));
            $presente = (bool) ($ins->asistencia->presente ?? false);
            $fechaReg = !empty($ins->fecha_inscripcion)
                ? \Carbon\Carbon::parse($ins->fecha_inscripcion)->format('d M Y, H:i') . ' hrs'
                : 'Registrado';

            $partes = preg_split('/\s+/', trim($nombre));
            $iniciales = strtoupper(mb_substr($partes[0] ?? 'U', 0, 1) . mb_substr($partes[1] ?? ($partes[0] ?? 'S'), 0, 1));

            return [
                'id_inscripcion' => $ins->id_inscripcion ?? ($idx + 1),
                'matricula' => $matricula,
                'iniciales' => $iniciales,
                'nombre' => $nombre,
                'correo' => $correo,
                'fecha_registro' => $fechaReg,
                'presente' => $presente,
                'certificado_emitido' => $presente
                    && mb_strtolower((string) ($ins->evento?->estado ?? '')) === 'finalizado'
                    && (bool) $ins->asistencia?->certificado,
            ];
        });
    } else {
        $filas = collect();
    }

    $eventoObj = $evento
        ?? ($tieneAsistenciasBd ? ($asistencias->first()->inscripcion->evento ?? null) : null)
        ?? ($tieneInscripcionesBd ? ($inscripciones->first()->evento ?? null) : null);

    if ($eventoObj) {
        $nombreEvento = $eventoObj->nombre ?? 'Evento Académico';
        $categoriaEvento = $eventoObj->categoria->nombre ?? 'Evento Académico';
        $fechaEvento = !empty($eventoObj->fecha) ? \Carbon\Carbon::parse($eventoObj->fecha)->format('d M Y') : 'Por definir';
        $horaEvento = !empty($eventoObj->hora) ? substr((string) $eventoObj->hora, 0, 5) . ' hrs' : 'Por definir';
        $lugarEvento = $eventoObj->lugar ?? 'Campus Universitario';
        $cupoEvento = max(1, (int) ($eventoObj->cupo ?? $eventoObj->cupo_maximo ?? 150));
    } else {
        $nombreEvento = 'VII Congreso Internacional de Inteligencia Artificial y Ética Computacional';
        $categoriaEvento = 'Congreso Internacional';
        $fechaEvento = '18 - 20 Mayo 2025';
        $horaEvento = '09:00 - 18:30 hrs';
        $lugarEvento = 'Aula Magna (Campus Central)';
        $cupoEvento = 150;

        $filas = collect([
            ['id_inscripcion' => 1, 'matricula' => 'ALU-2022-49102', 'iniciales' => 'MP', 'nombre' => 'Marcos Peña Morales', 'correo' => 'marcos.pena@universidad.edu', 'fecha_registro' => '12 May 2025, 10:24 hrs', 'presente' => true],
            ['id_inscripcion' => 2, 'matricula' => 'ALU-2023-11804', 'iniciales' => 'SV', 'nombre' => 'Sofía Valenzuela Castro', 'correo' => 's.valenzuela@universidad.edu', 'fecha_registro' => '12 May 2025, 11:05 hrs', 'presente' => true],
            ['id_inscripcion' => 3, 'matricula' => 'ALU-2021-30519', 'iniciales' => 'CM', 'nombre' => 'Carlos Mendoza Ríos', 'correo' => 'c.mendoza@universidad.edu', 'fecha_registro' => '13 May 2025, 08:45 hrs', 'presente' => false],
            ['id_inscripcion' => 4, 'matricula' => 'ALU-2024-00215', 'iniciales' => 'LN', 'nombre' => 'Lucía Navarro Beltrán', 'correo' => 'l.navarro@universidad.edu', 'fecha_registro' => '13 May 2025, 12:30 hrs', 'presente' => true],
            ['id_inscripcion' => 5, 'matricula' => 'ALU-2022-67891', 'iniciales' => 'AG', 'nombre' => 'Alejandro Gómez Silva', 'correo' => 'a.gomez@universidad.edu', 'fecha_registro' => '14 May 2025, 09:12 hrs', 'presente' => true],
            ['id_inscripcion' => 6, 'matricula' => 'ALU-2023-88231', 'iniciales' => 'EP', 'nombre' => 'Elena Paredes Ruiz', 'correo' => 'e.paredes@universidad.edu', 'fecha_registro' => '14 May 2025, 16:40 hrs', 'presente' => false],
            ['id_inscripcion' => 7, 'matricula' => 'ALU-2022-15490', 'iniciales' => 'JR', 'nombre' => 'Javier Rivas Torres', 'correo' => 'j.rivas@universidad.edu', 'fecha_registro' => '15 May 2025, 08:15 hrs', 'presente' => true],
        ]);
    }

    $totalInscritos = $filas->count();
    $totalPresentes = $filas->where('presente', true)->count();
    $totalCertificados = $filas->where('certificado_emitido', true)->count();
    $totalPendientes = $totalInscritos - $totalPresentes;
    $porcentajeCupo = min(100, round(($totalInscritos / $cupoEvento) * 100, 1));
    $porcentajeQuorum = $totalInscritos > 0 ? (int) round(($totalPresentes / $totalInscritos) * 100) : 0;
@endphp

  <!-- Barra superior fija -->
  <header class="fixed top-0 left-0 right-0 h-16 bg-surface-container-lowest border-b border-surface-container-highest z-50 px-gutter">
    <div class="h-full w-full flex items-center justify-between">
      <div class="flex items-center gap-space-md">
        <button id="btnToggleSidebar" aria-label="Alternar menú lateral" class="p-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 cursor-pointer" type="button">
          <span class="material-symbols-outlined text-[24px]">menu</span>
        </button>
        <div class="flex items-center gap-space-sm">
          <div class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[22px]">school</span>
          </div>
          <span class="font-headline-md text-headline-md text-primary tracking-tight">Plataforma de Eventos Académicos</span>
        </div>
      </div>

      <div class="flex items-center gap-space-lg">
        <div class="flex items-center gap-space-sm py-1.5 px-3 rounded-full bg-surface-container-low">
          <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
          </div>
          <div class="flex flex-col">
            <span class="font-label-md text-label-md text-on-surface leading-tight">{{ $nombreAdmin }}</span>
            <span class="font-caption text-caption text-secondary font-semibold uppercase tracking-wider">Administrador</span>
          </div>
        </div>
        <div class="h-6 w-px bg-surface-container-highest"></div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant hover:text-error transition-colors px-2 py-1.5 rounded-lg hover:bg-error-container hover:text-on-error-container cursor-pointer" data-path="cerrar-sesion">
            <span class="material-symbols-outlined text-[20px]">logout</span>
            <span>Cerrar sesión</span>
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- Barra lateral -->

  <aside id="sidebarPanel" class="fixed left-0 top-16 bottom-0 w-64 bg-surface-container-lowest border-r border-surface-container-highest z-40 flex flex-col justify-between py-space-md transition-transform duration-200">
    <div class="flex flex-col gap-space-sm px-space-sm">
      <div class="px-space-md py-space-xs">
        <span class="font-caption text-caption text-on-surface-variant uppercase tracking-wider">Navegación Principal</span>
      </div>
      <nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-semibold">
        <a class="flex items-center gap-space-md px-space-md py-2.5 rounded-lg font-label-md text-label-md transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-on-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}" data-path="gestion-eventos" href="{{ route('admin.dashboard') }}">
          <span class="material-symbols-outlined text-[20px]">calendar_month</span>
          <span>Eventos</span>
        </a>

        <a class="flex items-center gap-space-md px-space-md py-2.5 rounded-lg font-label-md text-label-md transition-all {{ request()->routeIs('usuarios.*') ? 'bg-primary-container text-on-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}" data-path="usuarios" href="{{ route('usuarios.index') }}">
          <span class="material-symbols-outlined text-[20px]">group</span>
          <span>Usuarios</span>
        </a>

        <a class="flex items-center gap-space-md px-space-md py-2.5 rounded-lg font-label-md text-label-md transition-all {{ request()->routeIs('admin.reportes.*') ? 'bg-primary-container text-on-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}" data-path="reportes" href="{{ route('admin.reportes.index') }}">
          <span class="material-symbols-outlined text-[20px]">analytics</span>
          <span>Reportes</span>
        </a>
      </nav>
    </div>

    <div class="px-space-md pt-space-md border-t border-surface-container-highest">
      <div class="flex items-center gap-space-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-[16px]">verified_user</span>
        <span class="font-caption text-caption">Conexión Segura TLS 1.3</span>
      </div>
      <p class="font-caption text-caption text-outline mt-1">© {{ date('Y') }} Plataforma de Eventos Académicos</p>
    </div>
</aside>

  <!-- Contenido principal -->
  <div id="mainWrapper" class="pl-64 transition-all duration-200">
    <main class="relative pt-16 bg-surface min-h-screen w-full px-gutter py-space-lg">
      <div class="flex flex-col w-full">
        <!-- Toast -->
        <div class="toast-notificacion fixed bottom-6 right-6 z-50 flex items-center gap-space-sm bg-primary text-on-primary px-space-md py-3 rounded-lg shadow-xl" id="saveNotification">
          <span class="material-symbols-outlined text-[20px] text-tertiary-fixed">check_circle</span>
          <span class="font-label-md text-label-md">Asistencia guardada y sincronizada correctamente</span>
        </div>

        <!-- Breadcrumb y retorno -->
        <div class="flex flex-wrap items-center justify-between gap-space-md pb-space-md">
          <nav aria-label="Ruta de navegación" class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ $urlPanelAdmin }}">
              <span class="material-symbols-outlined text-[16px]">folder_open</span>
              <span>Gestión de Eventos</span>
            </a>
            <span class="text-outline-variant">/</span>
            <span class="text-on-surface-variant truncate max-w-[200px] sm:max-w-none">{{ $nombreEvento }}</span>
            <span class="text-outline-variant">/</span>
            <span class="font-label-sm text-label-sm text-primary font-semibold">Inscritos y Asistencia</span>
          </nav>

          <a class="inline-flex items-center gap-space-xs px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" href="{{ $urlPanelAdmin }}">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Volver a Eventos</span>
          </a>
        </div>

        <!-- Encabezado -->
        <div class="flex flex-col mb-space-lg">
          <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Control de Asistencia e Inscritos</h1>
          <p class="font-body-md text-body-md text-on-surface-variant mt-1">Gestiona la acreditación de asistencia y el estado de certificación para los estudiantes registrados en el evento.</p>
        </div>

        <!-- Tarjeta de contexto del evento -->
        <section class="bg-surface-container-lowest rounded-xl p-5 shadow-sm mb-space-lg">
          <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-center">
            <div class="xl:col-span-6 flex flex-col gap-2.5">
              <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container text-primary font-caption text-caption uppercase tracking-wider font-semibold">
                  <span class="w-1.5 h-1.5 rounded-full bg-secondary-container"></span>
                  {{ $categoriaEvento }}
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-tertiary-container/10 text-tertiary font-caption text-caption">
                  <span class="material-symbols-outlined text-[14px]">lock_clock</span>
                  Control activo
                </span>
              </div>

              <h2 class="font-headline-md text-headline-md text-on-surface leading-snug">
                {{ $nombreEvento }}
              </h2>

              <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant pt-0.5">
                <span class="flex items-center gap-1">
                  <span class="material-symbols-outlined text-[18px] text-outline">calendar_today</span>
                  {{ $fechaEvento }}
                </span>
                <span class="text-outline-variant">•</span>
                <span class="flex items-center gap-1">
                  <span class="material-symbols-outlined text-[18px] text-outline">schedule</span>
                  {{ $horaEvento }}
                </span>
                <span class="text-outline-variant">•</span>
                <span class="flex items-center gap-1">
                  <span class="material-symbols-outlined text-[18px] text-outline">location_on</span>
                  {{ $lugarEvento }}
                </span>
              </div>
            </div>

            <!-- Contadores -->
            <div class="xl:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div class="bg-surface-container-low rounded-lg p-3.5 flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                  <span class="font-caption text-caption uppercase tracking-wider font-semibold text-outline">Total Inscritos</span>
                  <div class="w-7 h-7 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[18px]">groups</span>
                  </div>
                </div>
                <div class="mt-2">
                  <div class="flex items-baseline gap-1">
                    <span class="font-headline-md text-headline-md text-on-surface" id="totalInscritosDisplay">{{ $totalInscritos }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">/ {{ $cupoEvento }} cupos</span>
                  </div>
                  <div class="w-full bg-surface-container-high h-1.5 rounded-full mt-2 overflow-hidden">
                    <div class="barra-cupo bg-primary h-full rounded-full" data-porcentaje="{{ $porcentajeCupo }}"></div>
                  </div>
                </div>
              </div>

              <div class="bg-surface-container-low rounded-lg p-3.5 flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                  <span class="font-caption text-caption uppercase tracking-wider font-semibold text-tertiary">Confirmados</span>
                  <div class="w-7 h-7 rounded-lg bg-tertiary-container/15 flex items-center justify-center text-tertiary">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                  </div>
                </div>
                <div class="mt-2">
                  <div class="flex items-baseline gap-1">
                    <span class="font-headline-md text-headline-md text-on-surface" id="confirmedCountDisplay">{{ $totalPresentes }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">asistieron</span>
                  </div>
                  <p class="font-caption text-caption text-tertiary font-semibold mt-1 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[13px]">trending_up</span>
                    <span id="quorumDisplay">{{ $porcentajeQuorum }}% de quorum total</span>
                  </p>
                </div>
              </div>

              <div class="bg-surface-container-low rounded-lg p-3.5 flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                  <span class="font-caption text-caption uppercase tracking-wider font-semibold text-outline">Certificados</span>
                  <div class="w-7 h-7 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[18px]">workspace_premium</span>
                  </div>
                </div>
                <div class="mt-2">
                  <div class="flex items-baseline gap-1">
                    <span class="font-headline-md text-headline-md text-on-surface" id="certificatesCountDisplay">{{ $totalCertificados }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">listos</span>
                  </div>
                  <p class="font-caption text-caption text-on-surface-variant mt-1">
                    Emisión autogenerada
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Barra de búsqueda, filtro y acciones -->
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-space-md mb-space-md">
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm flex-1 max-w-2xl">
            <div class="relative flex-1">
              <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none">search</span>
              <input class="w-full h-11 pl-10 pr-9 bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all shadow-sm" id="studentSearchInput" placeholder="Buscar por nombre, matrícula o correo..." type="text">
              <button class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface cursor-pointer" id="clearSearchBtn" title="Limpiar búsqueda" type="button">
                <span class="material-symbols-outlined text-[18px]">close</span>
              </button>
            </div>

            <div class="relative min-w-[190px]">
              <select class="w-full h-11 appearance-none bg-surface-container-lowest rounded-lg pl-3.5 pr-9 font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all shadow-sm cursor-pointer" id="statusFilter">
                <option value="all" id="optAll">Estado: Todos ({{ $totalInscritos }})</option>
                <option value="present" id="optPresent">Asistieron ({{ $totalPresentes }})</option>
                <option value="absent" id="optAbsent">Pendientes ({{ $totalPendientes }})</option>
              </select>
              <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-[20px] text-outline pointer-events-none">expand_more</span>
            </div>
          </div>

          <div class="flex items-center gap-space-sm self-end md:self-auto">
            <button class="h-11 px-3.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center gap-1.5 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 cursor-pointer" id="markAllPresentBtn" type="button">
              <span class="material-symbols-outlined text-[18px] text-secondary">checklist_rtl</span>
              <span>Marcar todos asistidos</span>
            </button>
            <button class="h-11 px-space-md rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md flex items-center gap-space-xs transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 cursor-pointer" id="saveAttendanceTopBtn" type="button">
              <span class="material-symbols-outlined text-[20px]">save</span>
              <span>Guardar asistencia</span>
            </button>
          </div>
        </div>

        <!-- Tabla de participantes -->
        <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
          <div class="overflow-x-auto w-full">
            <table class="w-full text-left text-on-surface font-body-md text-body-md">
              <thead>
                <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm tracking-wide uppercase">
                  <th class="py-3 px-3" scope="col">Matrícula</th>
                  <th class="py-3 px-3" scope="col">Estudiante</th>
                  <th class="py-3 px-3" scope="col">Correo Institucional</th>
                  <th class="py-3 px-3" scope="col">Fecha de Registro</th>
                  <th class="py-3 px-3 text-center" scope="col">Asistencia</th>
                  <th class="py-3 px-4" scope="col">Certificado</th>
                </tr>
              </thead>
              <tbody id="participantsTableBody">
                @foreach ($filas as $index => $fila)
                  @php
                    $esPresente = $fila['presente'];
                    $certificadoEmitido = $fila['certificado_emitido'] ?? false;
                    $fondoFila = $index % 2 === 0 ? 'bg-surface-container-lowest' : 'bg-surface-container-low/30';
                  @endphp
                  <tr class="fila-participante hover:bg-surface-container-lowest/80 transition-colors {{ $fondoFila }}"
                      data-status="{{ $esPresente ? 'present' : 'absent' }}"
                      data-student-id="{{ $fila['id_inscripcion'] }}"
                      data-inscripcion-id="{{ $fila['id_inscripcion'] }}"
                      data-certificado="{{ $certificadoEmitido ? 'true' : 'false' }}"
                      data-usuario-registro="{{ auth()->user()->id_usuario ?? auth()->id() }}">
                    <td class="py-3 px-3 font-mono text-body-sm text-primary font-semibold whitespace-nowrap">
                      <span class="bg-surface-container-low px-2 py-1 rounded">{{ $fila['matricula'] }}</span>
                    </td>
                    <td class="py-3 px-3 whitespace-nowrap">
                      <div class="flex items-center gap-space-sm">
                        <div class="w-8 h-8 rounded-full {{ $index % 3 === 0 ? 'bg-primary-fixed text-on-primary-fixed' : ($index % 3 === 1 ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-surface-container-high text-on-surface-variant') }} flex items-center justify-center font-label-sm text-label-sm font-semibold">
                          {{ $fila['iniciales'] }}
                        </div>
                        <div class="flex flex-col">
                          <span class="font-label-md text-label-md text-on-surface font-medium student-name">{{ $fila['nombre'] }}</span>
                          <span class="font-caption text-caption text-outline">Participante registrado</span>
                        </div>
                      </div>
                    </td>
                    <td class="py-3 px-3 font-body-sm text-body-sm text-on-surface-variant student-email whitespace-nowrap">
                      {{ $fila['correo'] }}
                    </td>
                    <td class="py-3 px-3 font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap">
                      {{ $fila['fecha_registro'] }}
                    </td>
                    <td class="py-3 px-3 text-center whitespace-nowrap">
                      <button aria-checked="{{ $esPresente ? 'true' : 'false' }}" class="attendance-toggle inline-flex items-center gap-2 px-3 py-1.5 rounded-full transition-all {{ $esPresente ? 'bg-tertiary-container/15 text-tertiary hover:bg-tertiary-container/25' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }} cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-1" role="switch" type="button">
                        <span class="toggle-pill w-4 h-4 rounded-full {{ $esPresente ? 'bg-tertiary' : 'bg-outline' }} transition-transform"></span>
                        <span class="toggle-label font-label-sm text-label-sm {{ $esPresente ? 'font-semibold' : 'font-medium' }}">{{ $esPresente ? 'Presente' : 'Ausente' }}</span>
                      </button>
                    </td>
                    <td class="py-3 px-3 pr-4 certificate-cell whitespace-nowrap">
                      @if ($certificadoEmitido)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-tertiary-container/15 text-tertiary font-label-sm text-label-sm whitespace-nowrap">
                          <span class="material-symbols-outlined text-[16px]">check_circle</span>
                          <span>Emitido</span>
                        </span>
                      @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm whitespace-nowrap">
                          <span class="material-symbols-outlined text-[16px] text-outline">schedule</span>
                          <span>{{ $esPresente ? 'Pendiente de cierre' : 'Pendiente' }}</span>
                        </span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>

<script src="{{ asset('JS/asistencia-control.js') }}"></script>
</body>
</html>
