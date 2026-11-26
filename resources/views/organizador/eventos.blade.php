<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Administrador — Plataforma de Eventos Académicos</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f7f9fb] text-[#191c1e] min-h-screen flex items-center justify-center p-6 font-sans">
  <div class="w-full max-w-lg bg-white rounded-xl border border-[#e0e3e5] shadow-sm p-8 space-y-5">
    <span class="inline-block text-xs font-semibold uppercase tracking-wider px-2.5 py-1 rounded bg-[#dce1ff] text-[#00236f]">
      Rol ID: {{ auth()->user()->id_rol }}
    </span>
    <h1 class="text-2xl font-bold">Vista de Organizador </h1>
    <p class="text-sm text-[#444651]">Sesión activa como {{ auth()->user()->nombre }} ({{ auth()->user()->correo }}).</p>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button
        type="submit"
        class="px-4 py-2 rounded-lg bg-[#1e3a8a] hover:bg-[#00236f] text-white text-sm font-semibold cursor-pointer"
      >
        Cerrar sesión
      </button>
    </form>
  </div>
</body>
</html>