<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Certificado de Participación</title>
  <style>
    body {
      font-family: "DejaVu Sans", Arial, sans-serif;
      background: #f2f4f6;
      margin: 0;
      padding: 24px;
      color: #191c1e;
    }
    .barra-acciones {
      max-width: 820px;
      margin: 0 auto 16px auto;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }
    .btn {
      padding: 10px 16px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      font-weight: 600;
      text-decoration: none;
      font-size: 14px;
    }
    .btn-primario {
      background: #1e3a8a;
      color: #ffffff;
    }
    .btn-secundario {
      background: #e6e8ea;
      color: #191c1e;
    }
    .certificado {
      max-width: 820px;
      margin: 0 auto;
      background: #ffffff;
      border: 8px solid #1e3a8a;
      padding: 40px 48px;
      box-sizing: border-box;
      text-align: center;
    }
    .folio {
      font-size: 12px;
      color: #757682;
      margin-bottom: 12px;
      letter-spacing: 0.05em;
    }
    h1 {
      color: #00236f;
      font-size: 28px;
      margin: 8px 0 18px 0;
    }
    .nombre {
      font-size: 24px;
      font-weight: 700;
      color: #191c1e;
      margin: 16px 0;
      border-bottom: 2px solid #c5c5d3;
      display: inline-block;
      padding-bottom: 6px;
    }
    .evento {
      font-size: 18px;
      font-weight: 600;
      color: #0058be;
      margin: 12px 0 24px 0;
    }
    .pie {
      margin-top: 32px;
      font-size: 13px;
      color: #444651;
    }
    @media print {
      body {
        background: #ffffff;
        padding: 0;
      }
      .barra-acciones {
        display: none;
      }
      .certificado {
        border-width: 6px;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="barra-acciones">
    <a class="btn btn-secundario" href="{{ route('certificados.index') }}">Volver</a>
    <button class="btn btn-primario" type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
  </div>

  <div class="certificado">
    <div class="folio">FOLIO: CERT-{{ str_pad($certificado->id_certificado ?? $certificado->id ?? 1, 4, '0', STR_PAD_LEFT) }}</div>
    <h1>CONSTANCIA DE PARTICIPACIÓN</h1>
    <p>Se otorga el presente certificado a:</p>
    <div class="nombre">{{ $usuario->nombre ?? auth()->user()->nombre }}</div>
    <p>Por su participación en el evento académico:</p>
    <div class="evento">{{ $evento->nombre ?? 'Evento Académico' }}</div>
    <div class="pie">
      Emitido el {{ \Carbon\Carbon::parse($certificado->fecha_emision)->translatedFormat('d \d\e F \d\e Y') }} • Plataforma de Eventos Académicos
    </div>
  </div>
</body>
</html>
