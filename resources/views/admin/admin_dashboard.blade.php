<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="web_dashboard" name="shell-type">
  <title>Gestión de Eventos Académicos - Administrador</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-eventos.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "background": "#f7f9fb",
            "surface-container": "#eceef0",
            "inverse-primary": "#b6c4ff",
            "on-primary-fixed-variant": "#264191",
            "on-background": "#191c1e",
            "surface-container-low": "#f2f4f6",
            "surface-container-lowest": "#ffffff",
            "error": "#ba1a1a",
            "on-surface": "#191c1e",
            "on-tertiary": "#ffffff",
            "primary-fixed": "#dce1ff",
            "primary-container": "#1e3a8a",
            "on-secondary-fixed": "#001a42",
            "tertiary-container": "#004942",
            "secondary-fixed-dim": "#adc6ff",
            "on-secondary": "#ffffff",
            "surface-bright": "#f7f9fb",
            "on-tertiary-fixed-variant": "#005049",
            "primary-fixed-dim": "#b6c4ff",
            "secondary-fixed": "#d8e2ff",
            "on-error": "#ffffff",
            "on-tertiary-fixed": "#00201d",
            "primary": "#00236f",
            "on-secondary-container": "#fefcff",
            "on-secondary-fixed-variant": "#004395",
            "surface": "#f7f9fb",
            "surface-container-highest": "#e0e3e5",
            "inverse-on-surface": "#eff1f3",
            "on-tertiary-container": "#4ebdb0",
            "on-error-container": "#93000a",
            "surface-dim": "#d8dadc",
            "surface-variant": "#e0e3e5",
            "secondary": "#0058be",
            "surface-container-high": "#e6e8ea",
            "surface-tint": "#4059aa",
            "on-primary-fixed": "#00164e",
            "on-primary": "#ffffff",
            "tertiary-fixed": "#89f5e7",
            "error-container": "#ffdad6",
            "on-primary-container": "#90a8ff",
            "outline-variant": "#c5c5d3",
            "tertiary": "#00312c",
            "on-surface-variant": "#444651",
            "inverse-surface": "#2d3133",
            "secondary-container": "#2170e4",
            "outline": "#757682",
            "tertiary-fixed-dim": "#6bd8cb"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "space-md": "1rem",
            "space-xs": "0.25rem",
            "margin": "2rem",
            "space-lg": "1.5rem",
            "space-xl": "2.5rem",
            "gutter": "1.5rem",
            "space-sm": "0.5rem"
          },
          "fontFamily": {
            "headline-md": ["Plus Jakarta Sans"],
            "caption": ["Inter"],
            "label-md": ["Inter"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "headline-lg": ["Plus Jakarta Sans"],
            "body-lg": ["Inter"],
            "label-sm": ["Inter"],
            "body-md": ["Inter"]
          },
          "fontSize": {
            "headline-md": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
            "caption": ["11px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "500" }],
            "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }],
            "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
            "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
            "headline-lg": ["30px", { "lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
            "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" }],
            "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }]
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

    // Rutas disponibles según routes/web.php
    $tieneRutaInscritos = \Illuminate\Support\Facades\Route::has('eventos.inscritos');
    $tieneRutaAsistencia = \Illuminate\Support\Facades\Route::has('eventos.asistencia');

    $urlStore = \Illuminate\Support\Facades\Route::has('eventos.store')
        ? route('eventos.store')
        : '#';

    $plantillaUpdate = \Illuminate\Support\Facades\Route::has('eventos.update')
        ? route('eventos.update', ['id' => '__ID__'])
        : '#';

    // Categorías
    if (!isset($listaCategorias) || is_null($listaCategorias)) {
        $listaCategorias = \App\Models\Categoria::orderBy('nombre')->get();
    } elseif (is_array($listaCategorias)) {
        $listaCategorias = collect($listaCategorias);
    }

    // Eventos desde BD
    if (!isset($eventos) || is_null($eventos)) {
        $eventos = \App\Models\Evento::with('categoria')
            ->withCount('inscripciones')
            ->orderByDesc('id_evento')
            ->get();
    } elseif (method_exists($eventos, 'getCollection')) {
        $eventos = $eventos->getCollection();
    } elseif ($eventos instanceof \Illuminate\Contracts\Pagination\Paginator) {
        $eventos = collect($eventos->items());
    } elseif (is_array($eventos)) {
        $eventos = collect($eventos);
    } elseif (!($eventos instanceof \Illuminate\Support\Collection)) {
        $eventos = collect($eventos);
    }

    $tieneEventosBd = $eventos instanceof \Illuminate\Support\Collection && $eventos->isNotEmpty();

    if ($tieneEventosBd) {
        $cards = $eventos->map(function ($ev) {
            $idEv = $ev->id_evento ?? $ev->id ?? 0;
            $cupoTotal = max(1, (int) ($ev->cupo ?? $ev->cupo_maximo ?? $ev->capacidad ?? 50));
            $inscritosCount = (int) ($ev->inscripciones_count ?? $ev->inscritos_count ?? $ev->inscritos ?? 0);
            $porcentaje = min(100, (int) round(($inscritosCount / $cupoTotal) * 100));
            $cuposRestantes = max(0, $cupoTotal - $inscritosCount);
            $catNombre = $ev->categoria->nombre ?? $ev->categoria ?? 'Evento Académico';
            $estadoRaw = mb_strtolower((string) ($ev->estado ?? 'activo'));

            if ($inscritosCount >= $cupoTotal || $estadoRaw === 'completo') {
                $estadoSlug = 'completo';
                $estadoLabel = 'Cupo completo';
            } elseif (in_array($estadoRaw, ['inactivo', 'borrador', 'cancelado'], true)) {
                $estadoSlug = 'proximo';
                $estadoLabel = ucfirst($ev->estado ?? 'Inactivo');
            } elseif ($estadoRaw === 'finalizado') {
                $estadoSlug = 'finalizado';
                $estadoLabel = 'Finalizado';
            } else {
                $estadoSlug = 'activo';
                $estadoLabel = 'Activo';
            }

            return [
                'id' => $idEv,
                'codigo' => 'EV-' . str_pad((string) $idEv, 4, '0', STR_PAD_LEFT),
                'categoria_slug' => \Illuminate\Support\Str::slug($catNombre),
                'categoria_label' => $catNombre,
                'estado_slug' => $estadoSlug,
                'estado_label' => $estadoLabel,
                'titulo' => $ev->nombre ?? 'Evento Académico',
                'descripcion' => $ev->descripcion ?? 'Sin descripción registrada.',
                'fecha_raw' => !empty($ev->fecha) ? \Carbon\Carbon::parse($ev->fecha)->format('Y-m-d') : '',
                'fecha_texto' => !empty($ev->fecha) ? \Carbon\Carbon::parse($ev->fecha)->format('d M Y') : 'Por definir',
                'hora_raw' => !empty($ev->hora) ? substr((string) $ev->hora, 0, 5) : '',
                'hora_texto' => !empty($ev->hora) ? substr((string) $ev->hora, 0, 5) . ' hrs' : 'Por definir',
                'ubicacion' => $ev->lugar ?? $ev->ubicacion ?? 'Campus Universitario',
                'inscritos' => $inscritosCount,
                'cupo' => $cupoTotal,
                'porcentaje' => $porcentaje,
                'restantes' => $cuposRestantes,
                'id_categoria' => $ev->id_categoria ?? $ev->categoria_id ?? '',
                'es_real' => true,
            ];
        });
    } else {
        $cards = collect();
    }
@endphp

  <!-- Barra superior fija -->
  <header class="fixed top-0 left-0 right-0 h-16 bg-surface-container-lowest border-b border-surface-container-highest z-50 px-gutter">
    <div class="h-full w-full flex items-center justify-between">
      <div class="flex items-center gap-space-md">
        <button id="btnToggleSidebar" aria-label="Alternar menú lateral" class="p-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="button">
          <span class="material-symbols-outlined text-[24px]">menu</span>
        </button>
        <div class="flex items-center gap-space-sm">
          <div class="w-9 h-9 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center">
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
      <nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary-container font-semibold rounded-lg">
        <a class="flex items-center gap-space-md px-space-md py-2.5 rounded-lg font-label-md text-label-md bg-primary-container text-on-primary font-semibold transition-all" data-path="gestion-eventos" href="{{ route('admin.dashboard') }}">
          <span class="material-symbols-outlined text-[20px]">calendar_month</span>
          <span>Eventos</span>
        </a>
        <a class="flex items-center gap-space-md px-space-md py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="usuarios" href="#">
          <span class="material-symbols-outlined text-[20px]">group</span>
          <span>Usuarios</span>
        </a>
        <a class="flex items-center gap-space-md px-space-md py-2.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="reportes" href="#">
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
      <p class="font-caption text-caption text-outline mt-1">© {{ date('Y') }} Portal de Congresos</p>
    </div>
  </aside>

  <!-- Contenido principal -->
  <div id="mainWrapper" class="pl-64 transition-all duration-200">
    <main class="relative pt-16 bg-surface min-h-screen w-full px-gutter py-space-lg">
      <div class="flex flex-col w-full gap-space-lg">
        @if (session('success'))
          <div class="rounded-xl bg-surface-container-lowest border border-tertiary-fixed-dim px-space-md py-3 text-tertiary-container font-label-md flex items-center gap-2 shadow-sm">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        <!-- Encabezado de Página -->
        <div class="flex flex-col gap-space-lg">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
            <div class="flex flex-col gap-space-xs max-w-3xl">
              <div class="flex items-center gap-space-xs text-primary font-caption text-caption tracking-wider uppercase">
                <span class="material-symbols-outlined text-[16px]">school</span>
                <span>Vicerrectorado de Investigación y Posgrado</span>
              </div>
              <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Gestión de Eventos Académicos</h1>
              <p class="font-body-md text-body-md text-on-surface-variant">Administra, supervisa aforos y gestiona la asistencia de congresos, seminarios y talleres universitarios.</p>
            </div>

            <div class="flex items-center gap-space-sm self-start md:self-auto">
              <button id="btnNuevoEvento" class="inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md transition-all shadow-sm cursor-pointer" type="button">
                <span class="material-symbols-outlined text-[20px]">add</span>
                <span>Nuevo evento</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Barra de Filtros, Búsqueda y Vistas -->
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-md flex-1">
            <!-- Buscador -->
            <div class="relative flex-1 min-w-[260px]">
              <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
              <input id="inputBuscarEvento" class="w-full h-11 pl-11 pr-4 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" placeholder="Buscar por título, ponente o palabra clave..." type="text">
            </div>

            <!-- Filtro Categoría -->
            <div class="relative min-w-[190px]">
              <select id="filtroCategoria" class="w-full h-11 px-3.5 pr-8 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary transition-all cursor-pointer">
                <option value="">Todas las categorías</option>
                @if ($listaCategorias->isNotEmpty())
                  @foreach ($listaCategorias as $cat)
                    @php $nombreCat = $cat->nombre ?? 'Categoría'; @endphp
                    <option value="{{ \Illuminate\Support\Str::slug($nombreCat) }}">{{ $nombreCat }}</option>
                  @endforeach
                @else
                  <option value="congreso-internacional">Congresos y Simposios</option>
                  <option value="taller-especializado">Talleres y Workshops</option>
                  <option value="seminario-doctoral">Seminarios Doctorales</option>
                  <option value="jornada-academica">Jornadas Académicas</option>
                @endif
              </select>
              <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">expand_more</span>
            </div>

            <!-- Filtro Estado -->
            <div class="relative min-w-[170px]">
              <select id="filtroEstado" class="w-full h-11 px-3.5 pr-8 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary transition-all cursor-pointer">
                <option value="">Todos los estados</option>
                <option value="activo">Activo / Abierto</option>
                <option value="completo">Cupo completo</option>
                <option value="proximo">Inactivo / Borrador</option>
                <option value="finalizado">Finalizado</option>
              </select>
              <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">expand_more</span>
            </div>
          </div>

          <!-- Selector de Vista -->
          <div class="flex items-center justify-between sm:justify-end gap-space-sm pt-space-xs lg:pt-0">
            <div class="flex items-center p-1 bg-surface-container-low rounded-lg">
              <button id="btnVistaGrid" aria-label="Vista de cuadrícula" class="px-2.5 py-1.5 rounded-md bg-surface-container-lowest text-primary shadow-sm cursor-pointer" type="button">
                <span class="material-symbols-outlined text-[18px]">grid_view</span>
              </button>
              <button id="btnVistaLista" aria-label="Vista de lista" class="px-2.5 py-1.5 rounded-md text-on-surface-variant hover:text-on-surface cursor-pointer" type="button">
                <span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Cuadrícula Principal de Eventos Académicos -->
        <div id="contenedorEventos" class="grid grid-cols-1 xl:grid-cols-2 gap-space-lg">
          @foreach ($cards as $card)
            @php
              $esLleno = $card['estado_slug'] === 'completo';
              $esBorrador = $card['estado_slug'] === 'proximo';
              $urlInscritos = $tieneRutaInscritos ? route('eventos.inscritos', $card['id']) : '#';
              $urlAsistencia = $tieneRutaAsistencia ? route('eventos.asistencia', $card['id']) : '#';
            @endphp
            <article
              class="tarjeta-evento bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden {{ $esBorrador ? 'opacity-95' : '' }}"
              data-titulo="{{ mb_strtolower($card['titulo'] . ' ' . $card['descripcion'] . ' ' . $card['ubicacion']) }}"
              data-categoria="{{ $card['categoria_slug'] }}"
              data-estado="{{ $card['estado_slug'] }}"
            >
              <div class="p-space-lg flex flex-col gap-space-md">
                <!-- Insignias Superiores -->
                <div class="flex items-center justify-between gap-space-sm flex-wrap">
                  <div class="flex items-center gap-space-xs">
                    <span class="inline-flex items-center gap-1 font-caption text-caption uppercase tracking-wider px-2.5 py-1 rounded-md {{ $esLleno ? 'bg-secondary-fixed text-on-secondary-fixed' : ($esBorrador ? 'bg-surface-container-high text-on-surface-variant' : 'bg-primary-fixed text-on-primary-fixed') }} font-semibold">
                      <span class="material-symbols-outlined text-[14px]">event</span>
                      {{ $card['categoria_label'] }}
                    </span>
                    <span class="font-caption text-caption text-on-surface-variant bg-surface-container px-2 py-1 rounded-md">ID: {{ $card['codigo'] }}</span>
                  </div>

                  <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2.5 py-1 rounded-full {{ $esLleno ? 'bg-error-container text-on-error-container' : ($esBorrador ? 'bg-surface-container-high text-on-surface-variant' : 'bg-surface-container-high text-tertiary-container') }} font-semibold">
                    <span class="w-2 h-2 rounded-full {{ $esLleno ? 'bg-error' : ($esBorrador ? 'bg-outline' : 'bg-on-tertiary-container') }}"></span>
                    {{ $card['estado_label'] }}
                  </span>
                </div>

                <!-- Título y Resumen -->
                <div class="flex flex-col gap-space-xs">
                  <h2 class="font-headline-md text-headline-md text-on-surface hover:text-primary transition-colors cursor-pointer leading-snug">
                    {{ $card['titulo'] }}
                  </h2>
                  <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">
                    {{ $card['descripcion'] }}
                  </p>
                </div>

                <!-- Fila de Detalles Logísticos -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm bg-surface-container-low p-space-md rounded-lg">
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined {{ $esBorrador ? 'text-outline' : 'text-secondary' }} text-[20px]">calendar_today</span>
                    <div class="flex flex-col">
                      <span class="font-caption text-caption text-on-surface-variant">Fecha</span>
                      <span class="font-label-sm text-label-sm text-on-surface font-semibold">{{ $card['fecha_texto'] }}</span>
                    </div>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined {{ $esBorrador ? 'text-outline' : 'text-secondary' }} text-[20px]">schedule</span>
                    <div class="flex flex-col">
                      <span class="font-caption text-caption text-on-surface-variant">Horario</span>
                      <span class="font-label-sm text-label-sm text-on-surface font-semibold">{{ $card['hora_texto'] }}</span>
                    </div>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined {{ $esBorrador ? 'text-outline' : 'text-secondary' }} text-[20px]">pin_drop</span>
                    <div class="flex flex-col min-w-0">
                      <span class="font-caption text-caption text-on-surface-variant">Ubicación</span>
                      <span class="font-label-sm text-label-sm text-on-surface font-semibold truncate" title="{{ $card['ubicacion'] }}">{{ $card['ubicacion'] }}</span>
                    </div>
                  </div>
                </div>

                <!-- Progreso y Aforo -->
                <div class="flex flex-col gap-space-xs pt-space-xs">
                  <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm text-on-surface font-medium flex items-center gap-1">
                      <span class="material-symbols-outlined text-[16px] {{ $esLleno ? 'text-error' : ($esBorrador ? 'text-outline' : 'text-primary') }}">groups</span>
                      Cupos confirmados
                    </span>
                    <div class="flex items-center gap-space-xs">
                      <span class="font-label-md text-label-md {{ $esLleno ? 'text-error' : ($esBorrador ? 'text-on-surface-variant' : 'text-primary') }} font-bold">{{ $card['inscritos'] }}/{{ $card['cupo'] }}</span>
                      <span class="font-caption text-caption text-on-surface-variant">({{ $card['porcentaje'] }}%)</span>
                    </div>
                  </div>
                  <div class="w-full bg-surface-container-high h-2.5 rounded-full overflow-hidden">
                    <div class="barra-aforo {{ $esLleno ? 'bg-error' : ($esBorrador ? 'bg-outline' : 'bg-primary-container') }} h-full rounded-full transition-all duration-500" data-porcentaje="{{ $card['porcentaje'] }}"></div>
                  </div>
                  @if ($esLleno)
                    <span class="font-caption text-caption text-error font-medium">Sin cupos disponibles</span>
                  @elseif ($card['restantes'] > 0 && $card['restantes'] <= 10)
                    <span class="font-caption text-caption text-error font-medium flex items-center gap-1">
                      <span class="material-symbols-outlined text-[14px]">warning</span>
                      Últimos {{ $card['restantes'] }} cupos disponibles
                    </span>
                  @elseif ($card['restantes'] > 10 && !$esBorrador)
                    <span class="font-caption text-caption text-secondary font-medium">{{ $card['restantes'] }} cupos disponibles</span>
                  @endif
                </div>
              </div>

              <!-- Barra de Acciones de Tarjeta -->
              <div class="bg-surface-container-low px-space-lg py-space-md flex flex-wrap items-center justify-between gap-space-sm">
                <div class="flex items-center gap-space-xs">
                  <a
                    href="{{ $urlInscritos }}"
                    class="inline-flex items-center gap-space-xs px-3 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-sm text-label-sm shadow-sm transition-colors cursor-pointer"
                  >
                    <span class="material-symbols-outlined text-[16px] text-secondary">people</span>
                    <span>Inscritos</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-caption font-bold">{{ $card['inscritos'] }}</span>
                  </a>

                  <a
                    href="{{ $urlAsistencia }}"
                    class="inline-flex items-center gap-space-xs px-3 py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-sm text-label-sm shadow-sm transition-colors cursor-pointer"
                  >
                    <span class="material-symbols-outlined text-[16px] text-on-tertiary-container">check_circle</span>
                    <span>Asistencia</span>
                  </a>
                </div>

                <div class="flex items-center gap-space-xs">
                 
                <button
  class="btn-editar-card p-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors shadow-sm cursor-pointer"
  title="Editar evento"
  type="button"
  data-id="{{ $card['id'] }}"
  data-titulo="{{ $card['titulo'] }}"
  data-descripcion="{{ $card['descripcion'] }}"
  data-fecha="{{ $card['fecha_raw'] }}"
  data-hora="{{ $card['hora_raw'] }}"
  data-ubicacion="{{ $card['ubicacion'] }}"
  data-cupo="{{ $card['cupo'] }}"
  data-categoria="{{ $card['id_categoria'] }}"
 data-estado="{{ $card['estado_label'] ?? 'Activo' }}"
>
  <span class="material-symbols-outlined text-[18px]">edit</span>
</button>

                  @if ($card['es_real'] && \Illuminate\Support\Facades\Route::has('eventos.destroy'))
                    <form action="{{ route('eventos.destroy', $card['id']) }}" method="POST" class="m-0" onsubmit="return confirm('¿Eliminar este evento?');">
                      @csrf
                      @method('DELETE')
                      <button class="p-2 rounded-lg bg-surface-container-lowest hover:bg-error-container hover:text-on-error-container text-on-surface-variant transition-colors shadow-sm cursor-pointer" title="Eliminar evento" type="submit">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                      </button>
                    </form>
                  @else
                    <button class="p-2 rounded-lg bg-surface-container-lowest hover:bg-error-container hover:text-on-error-container text-on-surface-variant transition-colors shadow-sm cursor-pointer" title="Eliminar evento" type="button">
                      <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </main>
  </div>

 
<!-- Modal Nuevo / Editar Evento -->
<div id="modalEventoAdmin" class="modal-backdrop-admin fixed inset-0 z-50 hidden items-center justify-center p-4">
  <div class="bg-surface-container-lowest rounded-xl border border-surface-container-highest w-full max-w-lg p-space-lg shadow-lg">
    <div class="flex items-center justify-between pb-3 border-b border-surface-container-high">
      <h3 id="modalEventoTitulo" class="font-headline-md text-headline-md text-on-surface">Nuevo evento</h3>
      <button type="button" id="btnCerrarModalEvento" class="text-on-surface-variant hover:text-on-surface cursor-pointer">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>

    <form
      id="formEventoAdmin"
      action="{{ $urlStore }}"
      data-url-store="{{ $urlStore }}"
      data-url-update="{{ $plantillaUpdate }}"
      method="POST"
      class="mt-4 space-y-4"
    >
      @csrf
      <div id="putMethodSlot"></div>

      @if ($errors->any())
        <div class="rounded-lg bg-error-container text-on-error-container px-4 py-3 text-body-sm">
          <p class="font-semibold mb-1">Revisa los siguientes campos:</p>
          <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div>
        <label for="evNombre" class="block font-label-sm text-label-sm text-on-surface mb-1">Nombre del evento</label>
        <input id="evNombre" name="nombre" value="{{ old('nombre') }}" type="text" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="evCategoria" class="block font-label-sm text-label-sm text-on-surface mb-1">Categoría</label>
          <select id="evCategoria" name="id_categoria" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">
            <option value="">Selecciona una categoría</option>
            @foreach ($listaCategorias as $cat)
              @php $catId = $cat->id_categoria ?? $cat->id; @endphp
              <option value="{{ $catId }}" @selected((string) old('id_categoria') === (string) $catId)>{{ $cat->nombre }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="evCupo" class="block font-label-sm text-label-sm text-on-surface mb-1">Cupo máximo</label>
          <input id="evCupo" name="cupo" type="number" min="1" value="{{ old('cupo', 50) }}" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
      </div>

      <div>
        <label for="evEstado" class="block font-label-sm text-label-sm text-on-surface mb-1">Estado</label>
        <select id="evEstado" name="estado" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">
          @foreach (['Activo', 'Inactivo', 'Finalizado', 'Cancelado'] as $estadoOption)
            <option value="{{ $estadoOption }}" @selected(old('estado', 'Activo') === $estadoOption)>{{ $estadoOption }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="evFecha" class="block font-label-sm text-label-sm text-on-surface mb-1">Fecha</label>
          <input id="evFecha" name="fecha" type="date" value="{{ old('fecha') }}" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">
        </div>

        <div>
          <label for="evHora" class="block font-label-sm text-label-sm text-on-surface mb-1">Hora</label>
          <input id="evHora" name="hora" type="time" value="{{ old('hora') }}" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
      </div>

      <div>
        <label for="evUbicacion" class="block font-label-sm text-label-sm text-on-surface mb-1">Ubicación</label>
        <input id="evUbicacion" name="lugar" type="text" value="{{ old('lugar') }}" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">
      </div>

      <div>
        <label for="evDescripcion" class="block font-label-sm text-label-sm text-on-surface mb-1">Descripción</label>
        <textarea id="evDescripcion" name="descripcion" rows="3" class="w-full rounded-lg bg-surface-container-low border border-outline-variant px-3.5 py-2 text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary">{{ old('descripcion') }}</textarea>
      </div>

      <div class="pt-2 flex justify-end gap-2">
        <button type="button" id="btnCancelarModalEvento" class="px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md cursor-pointer">Cancelar</button>
        <button type="submit" class="px-4 py-2 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md cursor-pointer">Guardar</button>
      </div>
    </form>
  </div>
</div>

@if ($errors->any())
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('modalEventoAdmin');
      if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      }
    });
  </script>
@endif

  <script src="{{ asset('js/admin-eventos.js') }}"></script>
</body>
</html>