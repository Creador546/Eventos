<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eventos — Plataforma de Eventos Académicos</title>
</head>
<body>
  <h1>Eventos Académicos</h1>
  <p>Total de eventos cargados: {{ isset($eventos) ? $eventos->count() : 0 }}</p>
  <a href="{{ route('login') }}">Ir al inicio de sesión</a>
</body>
</html>