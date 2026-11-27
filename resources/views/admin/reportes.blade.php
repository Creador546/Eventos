<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Reportes y Analítica - Plataforma de Eventos Académicos</title>
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <style>
    @layer base { html, body { margin: 0; padding: 0; } body { overscroll-behavior: none; } main > :first-child { margin-top: 0 !important; } main > :last-child { margin-bottom: 0 !important; } }
    ::-webkit-scrollbar { display: none; }
  </style>
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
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
          borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
          spacing: { "space-xl": "2.5rem", "space-sm": "0.5rem", "gutter": "1.5rem", "margin": "2rem", "space-xs": "0.25rem", "space-md": "1rem", "space-lg": "1.5rem" },
          fontFamily: {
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
          fontSize: {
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

  <header class="fixed top-0 left-0 right-0 h-16 bg-surface-container-lowest border-b border-surface-container-highest z-50 px-gutter">
    <div class="h-full w-full flex items-center justify-between">
      <div class="flex items-center gap-space-md">
        <button aria-label="Alternar menú lateral" class="p-space-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="button">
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
            <span class="font-label-md text-label-md text-on-surface leading-tight">{{ auth()->user()->nombre ?? 'Administrador' }}</span>
            <span class="font-caption text-caption text-secondary font-semibold uppercase tracking-wider">Administrador</span>
          </div>
        </div>

        <div class="h-6 w-px bg-surface-container-highest"></div>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant hover:text-error transition-colors px-2 py-1.5 rounded-lg hover:bg-error-container hover:text-on-error-container cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">logout</span>
            <span>Cerrar sesión</span>
          </button>
        </form>
      </div>
    </div>
  </header>

// menu lateral

<aside class="fixed left-0 top-16 bottom-0 w-64 bg-surface-container-lowest border-r border-surface-container-highest z-40 flex flex-col justify-between py-space-md">
    <div class="flex flex-col gap-space-sm px-space-sm">
      <div class="px-space-md py-space-xs">
        <span class="font-caption text-caption text-on-surface-variant uppercase tracking-wider">Navegación Principal</span>
      </div>
      <nav class="flex flex-col gap-space-xs">
        <a @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
           class="flex items-center gap-2.5 px-space-md py-2.5 rounded-lg font-label-md text-label-md transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
           href="{{ route('admin.dashboard') }}">
          <span class="material-symbols-outlined text-[20px]">calendar_month</span>
          <span>Eventos</span>
        </a>

        <a @if(request()->routeIs('usuarios.*')) aria-current="page" @endif
           class="flex items-center gap-2.5 px-space-md py-2.5 rounded-lg font-label-md text-label-md transition-all {{ request()->routeIs('usuarios.*') ? 'bg-primary-container text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
           href="{{ route('usuarios.index') }}">
          <span class="material-symbols-outlined text-[20px]">group</span>
          <span>Usuarios</span>
        </a>

        <a @if(request()->routeIs('admin.reportes.*')) aria-current="page" @endif
           class="flex items-center gap-2.5 px-space-md py-2.5 rounded-lg font-label-md text-label-md transition-all {{ request()->routeIs('admin.reportes.*') ? 'bg-primary-container text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
           href="{{ route('admin.reportes.index') }}">
          <span class="material-symbols-outlined text-[20px]">analytics</span>
          <span>Reportes</span>
        </a>
      </nav>
    </div>

    <div class="px-space-md pt-space-md border-t border-surface-container-highest">
      <div class="flex items-center gap-space-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-[16px]">verified_user</span>
        <span class="font-caption text-caption">Portal Oficial Verificado</span>
      </div>
      <p class="font-caption text-caption text-outline mt-1">© {{ date('Y') }} Plataforma de Eventos Académicos</p>
    </div>
</aside>

  <div class="pl-64">
    <main class="relative pt-16 bg-surface min-h-screen w-full px-gutter py-space-lg">
      <div class="flex flex-col w-full">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-space-xs text-on-surface-variant font-caption text-caption mb-space-sm">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Administración</a>
          <span class="material-symbols-outlined text-[14px]">chevron_right</span>
          <span class="font-semibold text-primary">Reportes y Analítica de Eventos</span>
        </div>

        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-lg">
          <div>
            <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Reportes y Analítica de Eventos</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">
              Monitoreo de rendimiento institucional, cupos, participación y emisión de certificados académicos.
            </p>
          </div>
        </div>

        <!-- 4 KPI Cards con datos reales -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-lg">
          <!-- KPI 1: Eventos Creados -->
          <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-caption text-caption text-on-surface-variant uppercase tracking-wider block">Eventos Creados</span>
                <span class="font-headline-lg text-headline-lg text-primary font-bold mt-1 block">{{ number_format($totalEventos) }}</span>
              </div>
              <div class="w-11 h-11 rounded-lg bg-surface-container-low text-primary-container flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">event_available</span>
              </div>
            </div>
            <div class="mt-space-md pt-space-xs flex items-center justify-between">
              <span class="font-caption text-caption text-on-surface-variant">Total registrado en el sistema</span>
            </div>
          </div>

          <!-- KPI 2: Participantes Inscritos -->
          <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-caption text-caption text-on-surface-variant uppercase tracking-wider block">Participantes Inscritos</span>
                <span class="font-headline-lg text-headline-lg text-primary font-bold mt-1 block">{{ number_format($totalInscritos) }}</span>
              </div>
              <div class="w-11 h-11 rounded-lg bg-surface-container-low text-secondary flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">group_add</span>
              </div>
            </div>
            <div class="mt-space-md pt-space-xs flex items-center justify-between">
              <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">
                {{ $porcentajeAforo }}% de aforo global
              </span>
              <div class="w-16 bg-surface-container-high rounded-full h-1.5 overflow-hidden">
                <div class="bg-secondary h-1.5 rounded-full" style="width: {{ min($porcentajeAforo, 100) }}%"></div>
              </div>
            </div>
          </div>

          <!-- KPI 3: Asistencias Registradas -->
          <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-caption text-caption text-on-surface-variant uppercase tracking-wider block">Asistencias Confirmadas</span>
                <span class="font-headline-lg text-headline-lg text-on-surface font-bold mt-1 block">{{ number_format($totalAsistencias) }}</span>
              </div>
              <div class="w-11 h-11 rounded-lg bg-surface-container-low text-tertiary-container flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">how_to_reg</span>
              </div>
            </div>
            <div class="mt-space-md pt-space-xs flex items-center justify-between">
              <span class="inline-flex items-center gap-1 font-caption text-caption font-semibold px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed">
                <span class="material-symbols-outlined text-[13px]">check_circle</span>
                {{ $porcentajeAsistencia }}% asistencia global
              </span>
            </div>
          </div>

          <!-- KPI 4: Certificados Emitidos -->
          <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-caption text-caption text-on-surface-variant uppercase tracking-wider block">Certificados Emitidos</span>
                <span class="font-headline-lg text-headline-lg text-on-surface font-bold mt-1 block">{{ number_format($totalCertificados) }}</span>
              </div>
              <div class="w-11 h-11 rounded-lg bg-surface-container-low text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
              </div>
            </div>
            <div class="mt-space-md pt-space-xs flex items-center justify-between">
              <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">
                {{ $porcentajeCertificados }}% de asistentes certificados
              </span>
            </div>
          </div>
        </div>

        <!-- Tabla Detallada por Evento -->
        <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
          <div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md">
            <div class="flex flex-col">
              <h3 class="font-headline-md text-headline-md text-on-surface">Desglose Detallado por Evento</h3>
              <span class="font-caption text-caption text-on-surface-variant">Historial consolidado con aforos, tasas de asistencia y acreditaciones</span>
            </div>

            <!-- Filtros y búsqueda -->
            <div class="flex flex-wrap items-center gap-space-sm">
              <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-[18px] text-outline">search</span>
                <input class="w-full pl-9 pr-3 py-2 bg-surface-container-low text-on-surface font-body-sm text-body-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all" id="tableSearch" placeholder="Buscar por evento o categoría..." type="text">
              </div>
              <div class="relative">
                <select aria-label="Filtrar por estado" class="pl-3 pr-8 py-2 bg-surface-container-low text-on-surface font-label-md text-label-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary appearance-none cursor-pointer" id="statusFilter">
                  <option value="ALL">Todos los estados</option>
                  <option value="activo">Activo</option>
                  <option value="finalizado">Finalizado</option>
                  <option value="cancelado">Cancelado</option>
                </select>
                <span class="material-symbols-outlined absolute right-2 top-2.5 text-[18px] text-outline pointer-events-none">expand_more</span>
              </div>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left" id="eventsAnalyticalTable">
              <thead class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                <tr>
                  <th class="py-3 px-space-md">Evento Académico</th>
                  <th class="py-3 px-space-md">Estado</th>
                  <th class="py-3 px-space-md">Aforo y Registro</th>
                  <th class="py-3 px-space-md">Asistencia Confirmada</th>
                  <th class="py-3 px-space-md">Certificados Emitidos</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-surface-container text-on-surface font-body-md text-body-md" id="tableBody">
                @forelse ($eventos as $evento)
                  @php
                    $estadoNormalizado = strtolower((string) $evento->estado);
                    $cupo = max((int) $evento->cupo_maximo, 1);
                    $porcentajeCupo = min(round(($evento->total_inscritos / $cupo) * 100), 100);
                    $porcentajeAsistEvento = $evento->total_inscritos > 0
                        ? round(($evento->asistencias_confirmadas / $evento->total_inscritos) * 100, 1)
                        : 0;
                  @endphp

                  <tr class="hover:bg-surface-container-low/60 transition-colors" data-status="{{ $estadoNormalizado }}">
                    <td class="py-4 px-space-md">
                      <div class="flex flex-col">
                        <span class="font-semibold text-primary">{{ $evento->nombre }}</span>
                        <span class="font-caption text-caption text-on-surface-variant flex items-center gap-1 mt-0.5">
                          <span class="material-symbols-outlined text-[13px]">category</span>
                          {{ $evento->categoria->nombre ?? 'Sin categoría' }}
                          @if ($evento->fecha)
                            • {{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }}
                          @endif
                          @if ($evento->lugar)
                            • {{ $evento->lugar }}
                          @endif
                        </span>
                      </div>
                    </td>

                    <td class="py-4 px-space-md whitespace-nowrap">
                      @if ($estadoNormalizado === 'activo')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-secondary-fixed text-on-secondary-fixed font-semibold">
                          <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                          Activo
                        </span>
                      @elseif ($estadoNormalizado === 'finalizado')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-tertiary-fixed text-on-tertiary-fixed font-semibold">
                          <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                          Finalizado
                        </span>
                      @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-surface-container text-on-surface-variant font-semibold">
                          <span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                          {{ ucfirst($estadoNormalizado) }}
                        </span>
                      @endif
                    </td>

                    <td class="py-4 px-space-md">
                      <div class="flex flex-col gap-1 w-44">
                        <div class="flex justify-between font-label-sm text-label-sm">
                          <span class="font-medium text-on-surface">{{ $evento->total_inscritos }} / {{ $evento->cupo_maximo }}</span>
                          <span class="font-semibold text-primary">{{ $porcentajeCupo }}%</span>
                        </div>
                        <div class="w-full bg-surface-container-high rounded-full h-1.5 overflow-hidden">
                          <div class="bg-primary h-1.5 rounded-full" style="width: {{ $porcentajeCupo }}%"></div>
                        </div>
                      </div>
                    </td>

                    <td class="py-4 px-space-md whitespace-nowrap">
                      <div class="flex items-center gap-2">
                        <span class="font-semibold text-on-surface">{{ $evento->asistencias_confirmadas }}</span>
                        <span class="font-caption text-caption font-semibold px-2 py-0.5 rounded bg-tertiary-fixed/60 text-on-tertiary-fixed">
                          {{ $porcentajeAsistEvento }}%
                        </span>
                      </div>
                    </td>

                    <td class="py-4 px-space-md whitespace-nowrap">
                      <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                        <span class="font-semibold">{{ $evento->certificados_emitidos }} emitidos</span>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="py-8 px-space-md text-center text-on-surface-variant">
                      No hay eventos registrados para generar reportes todavía.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="p-space-md bg-surface-container-lowest flex items-center justify-between border-t border-surface-container">
            <span class="font-caption text-caption text-on-surface-variant" id="rowCountDisplay">
              Mostrando {{ $eventos->count() }} {{ $eventos->count() === 1 ? 'evento registrado' : 'eventos registrados' }}
            </span>
          </div>
        </div>

      </div>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const searchInput = document.getElementById('tableSearch');
      const statusSelect = document.getElementById('statusFilter');
      const tableRows = document.querySelectorAll('#tableBody tr[data-status]');
      const rowCountDisplay = document.getElementById('rowCountDisplay');

      function filterTable() {
        const query = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusSelect.value;
        let visibleCount = 0;

        tableRows.forEach(row => {
          const rowText = row.textContent.toLowerCase();
          const rowStatus = row.getAttribute('data-status');

          const matchesQuery = !query || rowText.includes(query);
          const matchesStatus = selectedStatus === 'ALL' || rowStatus === selectedStatus;

          if (matchesQuery && matchesStatus) {
            row.style.display = '';
            visibleCount++;
          } else {
            row.style.display = 'none';
          }
        });

        if (rowCountDisplay) {
          rowCountDisplay.textContent = `Mostrando ${visibleCount} de ${tableRows.length} eventos registrados`;
        }
      }

      if (searchInput) searchInput.addEventListener('input', filterTable);
      if (statusSelect) statusSelect.addEventListener('change', filterTable);
    });
  </script>
</body>
</html>