<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión — Plataforma de Eventos Académicos</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="{{ asset('js/login.js') }}"></script>
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="bg-[#f7f9fb] text-[#191c1e] min-h-screen flex flex-col justify-between font-['Inter',sans-serif]">
  <main class="flex-1 flex items-center justify-center p-6">
    <div class="w-full max-w-md">
      <div class="bg-white rounded-xl shadow-sm border border-[#e0e3e5] overflow-hidden">
        <div class="h-1.5 bg-[#1e3a8a]"></div>

        <!-- Encabezado -->
        <header class="px-8 pt-8 pb-6 text-center">
          <div class="w-12 h-12 rounded-xl bg-[#dce1ff] text-[#00236f] flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-2xl">school</span>
          </div>
          <h1 class="text-2xl font-bold text-[#191c1e] font-['Plus_Jakarta_Sans',sans-serif]">
            Plataforma de Eventos Académicos
          </h1>
          <p class="text-sm text-[#444651] mt-1">Inicia sesión con tu cuenta institucional</p>
        </header>

        <!-- Mensajes de error de validación / autenticación -->
        @if ($errors->any())
          <div id="validation-banner" class="mx-8 mb-4 p-3.5 rounded-lg bg-[#ffdad6] text-[#93000a] text-sm flex items-start gap-2.5" role="alert">
            <span class="material-symbols-outlined text-lg shrink-0 mt-0.5">error</span>
            <div class="space-y-1">
              @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Formulario conectado a AuthController@login -->
        <form id="academic-login-form" class="px-8 pb-8 space-y-5" method="POST" action="{{ route('login.post') }}">
          @csrf

          <!-- Correo -->
          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label for="institutional-email" class="text-sm font-medium text-[#191c1e]">Correo electrónico</label>
              <span class="text-xs text-[#757682]">Cuenta institucional</span>
            </div>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-[#757682] text-xl absolute left-3 pointer-events-none">mail</span>
              <input
                id="institutional-email"
                name="correo"
                type="email"
                value="{{ old('correo') }}"
                autocomplete="email"
                placeholder="ejemplo@universidad.edu"
                required
                class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-[#f7f9fb] border border-[#c5c5d3] rounded-lg focus:outline-none focus:border-[#1e3a8a] focus:bg-white transition"
              >
            </div>
          </div>

          <!-- Contraseña -->
          <div>
            <label for="academic-password" class="block text-sm font-medium text-[#191c1e] mb-1.5">Contraseña</label>
            <div class="relative flex items-center">
              <span class="material-symbols-outlined text-[#757682] text-xl absolute left-3 pointer-events-none">lock</span>
              <input
                id="academic-password"
                name="contrasena"
                type="password"
                autocomplete="current-password"
                placeholder="••••••••••••"
                required
                class="w-full pl-10 pr-11 py-2.5 text-sm bg-[#f7f9fb] border border-[#c5c5d3] rounded-lg focus:outline-none focus:border-[#1e3a8a] focus:bg-white transition"
              >
              <button
                id="toggle-password-visibility"
                type="button"
                aria-label="Mostrar contraseña"
                class="absolute right-2.5 p-1 text-[#444651] hover:text-[#191c1e] rounded"
              >
                <span id="password-toggle-icon" class="material-symbols-outlined text-xl">visibility</span>
              </button>
            </div>
          </div>

          <!-- Opciones auxiliares -->
          <div class="flex items-center justify-between text-xs">
            <label for="remember-session" class="flex items-center gap-2 text-[#444651] cursor-pointer">
              <input id="remember-session" name="remember" type="checkbox" class="rounded border-[#c5c5d3] text-[#1e3a8a]">
              <span>Recordarme en este equipo</span>
            </label>
            <a href="#recuperar-acceso" class="font-medium text-[#0058be] hover:underline">¿Olvidaste tu contraseña?</a>
          </div>

          <!-- Botón principal -->
          <div class="pt-1">
            <button
              id="submit-auth-btn"
              type="submit"
              class="w-full py-2.5 px-4 rounded-lg bg-[#1e3a8a] hover:bg-[#00236f] disabled:opacity-60 text-white text-sm font-semibold flex items-center justify-center gap-2 transition cursor-pointer"
            >
              <span>Iniciar sesión</span>
              <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
          </div>
        </form>

        <!-- Pie de tarjeta -->
        <div class="px-8 py-5 bg-[#f2f4f6] border-t border-[#e0e3e5] text-center space-y-2">
          <p class="text-xs text-[#444651]">
            Acceso exclusivo para docentes, investigadores, estudiantes y personal universitario autorizado.
          </p>
          <div class="text-xs flex items-center justify-center gap-1.5">
            <span class="text-[#757682]">¿Necesitas soporte técnico?</span>
            <a href="#soporte-academico" class="font-medium text-[#0058be] hover:underline">Contactar a soporte</a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="py-4 px-6 text-center text-xs text-[#757682] flex flex-wrap items-center justify-center gap-2">
    <span class="inline-flex items-center gap-1">
      <span class="material-symbols-outlined text-sm">lock</span>
      Conexión cifrada TLS 1.3
    </span>
    <span>•</span>
    <span>Plataforma de Eventos Académicos © 2026</span>
    <span>•</span>
    <span class="inline-flex items-center gap-1">
      <span class="material-symbols-outlined text-sm">language</span>
      Español (ES)
    </span>
  </footer>
</body>
</html>