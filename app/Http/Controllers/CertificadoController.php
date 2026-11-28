<?php

namespace App\Http\Controllers;

use App\Models\Certificado;
use App\Services\EmisionCertificados;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CertificadoController extends Controller
{
    public function index()
    {
        $usuarioId = auth()->id();
        $emision = app(EmisionCertificados::class);
        $emision->emitirParaUsuario($usuarioId);

        $certificados = Certificado::with(['asistencia.inscripcion.evento'])
            ->whereHas('asistencia', function ($query) use ($usuarioId) {
                $query->where('presente', true)
                    ->whereHas('inscripcion', function ($inscripcion) use ($usuarioId) {
                        $inscripcion->where('id_usuario', $usuarioId)
                            ->where('estado', 'Inscrito');
                    });
            })
            ->orderByDesc('id_certificado')
            ->get()
            ->filter(fn ($certificado) => $emision->eventoFinalizado($certificado->asistencia?->inscripcion?->evento));

        return view('certificados.index', compact('certificados'));
    }

    public function descargar(Certificado $certificado)
    {
        $certificado->loadMissing('asistencia.inscripcion.evento', 'asistencia.inscripcion.usuario');

        $inscripcion = $certificado->asistencia?->inscripcion;
        $propietarioId = $inscripcion?->id_usuario;
        $evento = $inscripcion?->evento;
        abort_unless(
            auth()->user()->tieneRol('Estudiante', 3)
            && (int) $propietarioId === (int) auth()->id()
            && $inscripcion?->estado === 'Inscrito'
            && (bool) $certificado->asistencia?->presente
            && app(EmisionCertificados::class)->eventoFinalizado($evento),
            403
        );

        $alumno = $inscripcion?->usuario;
        $nombreSlug = Str::slug($evento?->nombre ?? 'certificado');
        $nombreDescarga = "certificado-{$nombreSlug}-{$certificado->id_certificado}.pdf";

        $folio = 'CERT-' . str_pad($certificado->id_certificado, 5, '0', STR_PAD_LEFT);
        $nombreAlumno = $alumno->nombre ?? (auth()->user()->nombre ?? 'Estudiante');
        $nombreEvento = $evento->nombre ?? 'Evento Academico';
        $fechaEmision = $certificado->fecha_emision
            ? Carbon::parse($certificado->fecha_emision)->format('d/m/Y')
            : now()->format('d/m/Y');
        $fechaEvento = $evento?->fecha
            ? Carbon::parse($evento->fecha)->format('d/m/Y')
            : '';

        $pdfContenido = $this->construirPdfDisenado([
            'institucion' => 'PLATAFORMA DE EVENTOS ACADÉMICOS',
            'titulo'      => 'Certificado de Asistencia',
            'subtitulo'   => 'Otorgado a',
            'alumno'      => $nombreAlumno,
            'motivo'      => 'Por su asistencia y participación en el evento académico',
            'evento'      => $nombreEvento,
            'detalle'     => trim(implode('  ·  ', array_filter([$fechaEvento, Str::limit((string) ($evento?->lugar ?? ''), 160)]))),
            'fecha'       => "Emitido el {$fechaEmision}",
            'folio'       => "Folio {$folio}",
        ]);

        return response($pdfContenido, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $nombreDescarga . '"',
        ]);
    }

    public function imprimir(Certificado $certificado)
    {
        $certificado->loadMissing('asistencia.inscripcion.evento', 'asistencia.inscripcion.usuario');

        $inscripcion = $certificado->asistencia?->inscripcion;
        abort_unless(
            auth()->user()->tieneRol('Estudiante', 3)
            && (int) ($inscripcion?->id_usuario) === (int) auth()->id()
            && $inscripcion?->estado === 'Inscrito'
            && (bool) $certificado->asistencia?->presente
            && app(EmisionCertificados::class)->eventoFinalizado($inscripcion?->evento),
            403
        );

        return view('certificados.imprimir', [
            'certificado' => $certificado,
            'evento' => $inscripcion?->evento,
            'usuario' => $inscripcion?->usuario ?? auth()->user(),
        ]);
    }

    private function limpiarTextoPdf(string $texto): string
    {
        $texto = strtr($texto, ['‘' => "'", '’' => "'", '“' => '"', '”' => '"', '–' => '-', '—' => '-']);
        $codificado = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $texto);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $codificado !== false ? $codificado : $texto);
    }

    private function construirPdfDisenado(array $datos): string
    {
        $ops = [];
        $azul = '0.000 0.137 0.435';
        $oro = '0.694 0.525 0.247';
        $gris = '0.285 0.318 0.369';

        $ancho = static function (string $texto, float $tamano): float {
            $texto = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $texto) ?: $texto;
            $unidades = 0;
            foreach (str_split($texto) as $caracter) {
                $unidades += str_contains('ilI.,:;!|\' ', $caracter) ? 0.27
                    : (str_contains('MW@', $caracter) ? 0.83 : (ctype_upper($caracter) ? 0.65 : 0.51));
            }

            return $unidades * $tamano;
        };
        $centrar = function (string $texto, float $y, float $tamano, string $fuente, string $color) use (&$ops, $ancho): void {
            $x = max(65, (842 - $ancho($texto, $tamano)) / 2);
            $ops[] = sprintf('BT %s rg /%s %.1F Tf %.2F %.1F Td (%s) Tj ET',
                $color, $fuente, $tamano, $x, $y, $this->limpiarTextoPdf($texto));
        };
        $lineas = static function (string $texto, int $caracteres): array {
            return explode("\n", wordwrap(trim(preg_replace('/\s+/u', ' ', $texto)), $caracteres, "\n"));
        };
        $circulo = static function (float $x, float $y, float $radio): string {
            $curva = $radio * 0.55228475;

            return sprintf('%.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c h',
                $x + $radio, $y,
                $x + $radio, $y + $curva, $x + $curva, $y + $radio, $x, $y + $radio,
                $x - $curva, $y + $radio, $x - $radio, $y + $curva, $x - $radio, $y,
                $x - $radio, $y - $curva, $x - $curva, $y - $radio, $x, $y - $radio,
                $x + $curva, $y - $radio, $x + $radio, $y - $curva, $x + $radio, $y);
        };

        // Hoja A4 horizontal con doble marco y detalles dorados.
        $ops[] = '0.980 0.976 0.961 rg 0 0 842 595 re f';
        $ops[] = '1 1 1 rg 24 24 794 547 re f';
        $ops[] = "{$azul} RG 3 w 24 24 794 547 re S";
        $ops[] = "{$oro} RG 0.8 w 34 34 774 527 re S";
        $ops[] = "{$oro} RG 1.3 w 48 48 m 92 48 l 48 48 m 48 92 l S";
        $ops[] = "{$oro} RG 1.3 w 750 48 m 794 48 l 794 48 m 794 92 l S";
        $ops[] = "{$oro} RG 1.3 w 48 503 m 48 547 l 48 547 m 92 547 l S";
        $ops[] = "{$oro} RG 1.3 w 750 547 m 794 547 l 794 547 m 794 503 l S";

        // Ícono de birrete usado por la plataforma: fondo azul con trazo blanco.
        $ops[] = "{$azul} rg 404 484 m 438 484 l 443 484 447 488 447 493 c 447 527 l 447 532 443 536 438 536 c 404 536 l 399 536 395 532 395 527 c 395 493 l 395 488 399 484 404 484 c h f";
        $ops[] = '1 1 1 RG 2.2 w 1 J 1 j 421 525 m 404 515 l 421 506 l 438 515 l 421 525 h S';
        $ops[] = '1 1 1 RG 2.2 w 1 J 1 j 410 511 m 410 501 l 421 495 l 432 501 l 432 511 S';
        $ops[] = '1 1 1 RG 2 w 1 J 438 515 m 438 501 l S';
        $ops[] = '1 1 1 rg 436 497 4 4 re f';
        $centrar($datos['institucion'], 464, 10, 'F2', $azul);
        $ops[] = "{$oro} RG 1.2 w 178 447 m 374 447 l 468 447 m 664 447 l S";
        $ops[] = "{$oro} rg {$circulo(421, 447, 4)} f";

        $centrar($datos['titulo'], 399, 31, 'F3', $azul);
        $centrar($datos['subtitulo'], 360, 12, 'F1', $gris);

        $nombreLineas = $lineas($datos['alumno'], 95);
        $tamanoNombre = count($nombreLineas) > 2 ? 16 : (count($nombreLineas) > 1 ? 21 : 25);
        foreach ($nombreLineas as $nombreLinea) {
            $tamanoNombre = min($tamanoNombre, 650 / max(1, $ancho($nombreLinea, 1)));
        }
        foreach ($nombreLineas as $indice => $nombreLinea) {
            $centrar($nombreLinea, 318 - $indice * 22, $tamanoNombre, 'F3', $azul);
        }
        $ySubrayado = min(272, 318 - (count($nombreLineas) - 1) * 22 - 18);
        $ops[] = "{$oro} RG 1.5 w 247 {$ySubrayado} m 595 {$ySubrayado} l S";

        $yMotivo = $ySubrayado - 28;
        $centrar($datos['motivo'], $yMotivo, 12, 'F1', $gris);
        $eventoLineas = $lineas($datos['evento'], 72);
        $tamanoEvento = count($eventoLineas) > 2 ? 13 : 17;
        foreach ($eventoLineas as $eventoLinea) {
            $tamanoEvento = min($tamanoEvento, 650 / max(1, $ancho($eventoLinea, 1)));
        }
        foreach ($eventoLineas as $indice => $eventoLinea) {
            $centrar($eventoLinea, $yMotivo - 33 - $indice * 18, $tamanoEvento, 'F2', $azul);
        }
        if ($datos['detalle'] !== '') {
            $detalleLineas = $lineas($datos['detalle'], 95);
            foreach ($detalleLineas as $indice => $detalleLinea) {
                $centrar($detalleLinea, 126 - $indice * 12, count($detalleLineas) > 1 ? 8 : 10, 'F1', $gris);
            }
        }

        $ops[] = "{$oro} RG 0.8 w 94 102 m 748 102 l S";
        $ops[] = sprintf('BT %s rg /F1 10 Tf 94 80 Td (%s) Tj ET', $gris, $this->limpiarTextoPdf($datos['fecha']));
        $folioX = 748 - $ancho($datos['folio'], 10);
        $ops[] = sprintf('BT %s rg /F2 10 Tf %.2F 80 Td (%s) Tj ET', $azul, $folioX, $this->limpiarTextoPdf($datos['folio']));
        $centrar('Documento emitido por la Plataforma de Eventos Académicos', 60, 9, 'F1', $gris);

        $stream = implode("\n", $ops);
        $len = strlen($stream);

        $obj1 = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $obj2 = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $obj3 = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Contents 4 0 R /Resources << /Font << /F1 5 0 R /F2 6 0 R /F3 7 0 R >> >> >>\nendobj\n";
        $obj4 = "4 0 obj\n<< /Length {$len} >>\nstream\n{$stream}\nendstream\nendobj\n";
        $obj5 = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>\nendobj\n";
        $obj6 = "6 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>\nendobj\n";
        $obj7 = "7 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Times-Bold /Encoding /WinAnsiEncoding >>\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ([$obj1, $obj2, $obj3, $obj4, $obj5, $obj6, $obj7] as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 8\n0000000000 65535 f \n";
        for ($i = 1; $i <= 7; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size 8 /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
