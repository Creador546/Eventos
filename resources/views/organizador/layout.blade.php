<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Organizador') — Plataforma de Eventos Académicos</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('CSS/organizador.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f7f9fb] text-[#191c1e]">
  <header class="org-header bg-white border-b border-[#e0e3e5]">
    <div class="mx-auto max-w-[1500px] px-5 h-16 flex items-center justify-between gap-4">
      <a href="{{ route('organizador.eventos.index') }}" class="flex items-center gap-3 text-[#00236f] font-bold min-w-0">
        <span class="material-symbols-outlined bg-[#dce1ff] rounded-lg p-2">school</span>
        <span class="truncate">Plataforma de Eventos Académicos</span>
      </a>
      <div class="flex items-center gap-4 shrink-0">
        <div class="hidden sm:flex flex-col text-right leading-tight">
          <strong class="text-sm">{{ auth()->user()->nombre }}</strong>
          <span class="text-xs text-[#0058be] uppercase tracking-wide">Organizador</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button class="text-sm font-semibold text-[#444651] hover:text-[#ba1a1a] flex items-center gap-1" type="submit">
            <span class="material-symbols-outlined">logout</span><span class="hidden sm:inline">Cerrar sesión</span>
          </button>
        </form>
      </div>
    </div>
  </header>
  <div class="org-shell mx-auto max-w-[1500px]">
    <aside class="org-sidebar bg-white border-r border-[#e0e3e5] p-5">
      <p class="text-xs uppercase tracking-wider text-[#757682] font-semibold mb-4">Navegación principal</p>
      <nav class="space-y-1">
        <a href="{{ route('organizador.eventos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold {{ request()->routeIs('organizador.eventos.index') ? 'bg-[#1e3a8a] text-white' : 'text-[#444651] hover:bg-[#f2f4f6]' }}">
          <span class="material-symbols-outlined">calendar_month</span> Mis eventos
        </a>
        @if (request()->routeIs('organizador.eventos.inscritos'))
          <span class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#1e3a8a] text-white text-sm font-semibold"><span class="material-symbols-outlined">groups</span> Inscritos y asistencia</span>
        @endif
      </nav>
      <p class="mt-8 text-xs text-[#757682]">Gestiona eventos, participantes y asistencia.</p>
    </aside>
    <main class="org-main p-5 md:p-8">
      @if (session('success'))<div class="org-alert border-[#6bd8cb] text-[#004942]" role="status">{{ session('success') }}</div>@endif
      @if (session('error'))<div class="org-alert border-[#ba1a1a] text-[#93000a]" role="alert">{{ session('error') }}</div>@endif
      @if ($errors->any())
        <div class="org-alert border-[#ba1a1a] text-[#93000a]" role="alert"><strong>Revisa los datos:</strong>
          <ul class="list-disc pl-5 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
      @endif
      @yield('content')
    </main>
  </div>
</body>
</html>
