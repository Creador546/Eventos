<?php

namespace App\Http\Controllers;

use App\Models\Certificado;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificadoController extends Controller
{
    public function index()
    {
        $usuarioId = auth()->id();

        $certificados = Certificado::with(['asistencia.inscripcion.evento'])
            ->whereHas('asistencia.inscripcion', function ($query) use ($usuarioId) {
                $query->where('id_usuario', $usuarioId);
            })
            ->orderByDesc('id_certificado')
            ->get();

        return view('certificados.index', compact('certificados'));
    }

    public function descargar(Certificado $certificado)
    {
        $certificado->loadMissing('asistencia.inscripcion.evento', 'asistencia.inscripcion.usuario');

        $inscripcion = $certificado->asistencia?->inscripcion;
        $propietarioId = $inscripcion?->id_usuario;

        abort_unless((int) $propietarioId === (int) auth()->id(), 403);

        $evento = $inscripcion?->evento;
        $alumno = $inscripcion?->usuario;
        $nombreSlug = Str::slug($evento?->nombre ?? 'certificado');
        $nombreDescarga = "certificado-{$nombreSlug}-{$certificado->id_certificado}.pdf";

        if (!empty($certificado->archivo_pdf)) {
            $rutaLimpia = ltrim((string) $certificado->archivo_pdf, '/');
            $rutaPublic = ltrim(preg_replace('#^(storage|public)/#', '', $rutaLimpia), '/');

            if (Storage::disk('public')->exists($rutaPublic)) {
                return response()->download(
                    storage_path('app/public/' . $rutaPublic),
                    $nombreDescarga
                );
            }

            if (Storage::disk('local')->exists($rutaLimpia)) {
                return response()->download(
                    storage_path('app/' . $rutaLimpia),
                    $nombreDescarga
                );
            }
        }

        $folio = 'CERT-' . str_pad($certificado->id_certificado, 5, '0', STR_PAD_LEFT);
        $nombreAlumno = $alumno->nombre ?? (auth()->user()->nombre ?? 'Estudiante');
        $nombreEvento = $evento->nombre ?? 'Evento Academico';
        $descripcionEvento = !empty(trim((string) ($evento?->descripcion ?? '')))
            ? trim((string) $evento->descripcion)
            : 'Sin descripcion disponible para este evento academico.';
        $fechaEmision = $certificado->fecha_emision
            ? Carbon::parse($certificado->fecha_emision)->format('d/m/Y')
            : now()->format('d/m/Y');

        $pdfContenido = $this->construirPdfDisenado([
            'institucion' => 'PLATAFORMA DE EVENTOS ACADEMICOS',
            'titulo'      => 'CERTIFICADO DE ASISTENCIA',
            'subtitulo'   => 'Se otorga el presente certificado a:',
            'alumno'      => $nombreAlumno,
            'motivo'      => 'Por su participacion y asistencia acreditada al evento:',
            'evento'      => $nombreEvento,
            'descripcion' => $descripcionEvento,
            'fecha'       => "Fecha de emision: {$fechaEmision}",
            'folio'       => "Folio: {$folio}",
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
        abort_unless((int) ($inscripcion?->id_usuario) === (int) auth()->id(), 403);

        return view('certificados.imprimir', [
            'certificado' => $certificado,
            'evento' => $inscripcion?->evento,
            'usuario' => $inscripcion?->usuario ?? auth()->user(),
        ]);
    }

    private function limpiarTextoPdf(string $texto): string
    {
        $mapa = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'ñ' => 'n', 'Ñ' => 'N', 'ü' => 'u', 'Ü' => 'U',
            '´' => '', '‘' => "'", '’' => "'", '“' => '"', '”' => '"', '–' => '-', '—' => '-',
        ];

        $limpio = strtr($texto, $mapa);
        $ascii = @iconv('UTF-8', 'ASCII//IGNORE', $limpio);
        $final = $ascii !== false ? $ascii : $limpio;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $final);
    }

    private function construirPdfDisenado(array $datos): string
    {
        $esc = fn(string $t): string => $this->limpiarTextoPdf($t);

        $institucion = $esc($datos['institucion']);
        $titulo = $esc($datos['titulo']);
        $subtitulo = $esc($datos['subtitulo']);
        $alumno = $esc($datos['alumno']);
        $motivo = $esc($datos['motivo']);
        $eventoLineas = array_map($esc, explode("\n", wordwrap($datos['evento'], 46, "\n", true)));

        $descripcionLineas = [];
        foreach (explode("\n", wordwrap($datos['descripcion'], 64, "\n", true)) as $lineaDesc) {
            $descripcionLineas[] = $esc($lineaDesc);
        }

        $fecha = $esc($datos['fecha']);
        $folio = $esc($datos['folio']);

        $ops = [];

        $ops[] = "0.969 0.976 0.984 rg";
        $ops[] = "0 0 612 792 re f";

        $ops[] = "1 1 1 rg";
        $ops[] = "36 36 540 720 re f";

        $ops[] = "0.118 0.227 0.541 RG";
        $ops[] = "3 w";
        $ops[] = "36 36 540 720 re S";

        $ops[] = "0.773 0.800 0.882 RG";
        $ops[] = "1 w";
        $ops[] = "46 46 520 700 re S";

        $ops[] = "0.000 0.137 0.435 rg";
        $ops[] = "46 676 520 70 re f";

        $ops[] = "BT";
        $ops[] = "1 1 1 rg";
        $ops[] = "/F2 13 Tf";
        $ops[] = "70 706 Td";
        $ops[] = "({$institucion}) Tj";
        $ops[] = "ET";

        $ops[] = "BT";
        $ops[] = "0.000 0.137 0.435 rg";
        $ops[] = "/F2 22 Tf";
        $ops[] = "70 625 Td";
        $ops[] = "({$titulo}) Tj";
        $ops[] = "ET";

        $ops[] = "0.000 0.345 0.745 RG";
        $ops[] = "2 w";
        $ops[] = "70 610 m 542 610 l S";

        $ops[] = "BT";
        $ops[] = "0.267 0.275 0.318 rg";
        $ops[] = "/F1 12 Tf";
        $ops[] = "70 572 Td";
        $ops[] = "({$subtitulo}) Tj";
        $ops[] = "ET";

        $ops[] = "BT";
        $ops[] = "0.098 0.110 0.118 rg";
        $ops[] = "/F2 20 Tf";
        $ops[] = "70 538 Td";
        $ops[] = "({$alumno}) Tj";
        $ops[] = "ET";

        $ops[] = "0.773 0.800 0.882 RG";
        $ops[] = "1 w";
        $ops[] = "70 522 m 420 522 l S";

        $ops[] = "BT";
        $ops[] = "0.267 0.275 0.318 rg";
        $ops[] = "/F1 12 Tf";
        $ops[] = "70 488 Td";
        $ops[] = "({$motivo}) Tj";
        $ops[] = "ET";

        $yEvento = 456;
        foreach ($eventoLineas as $lineaEv) {
            $ops[] = "BT";
            $ops[] = "0.000 0.345 0.745 rg";
            $ops[] = "/F2 15 Tf";
            $ops[] = "70 {$yEvento} Td";
            $ops[] = "({$lineaEv}) Tj";
            $ops[] = "ET";
            $yEvento -= 22;
        }

        if (!empty($descripcionLineas)) {
            $yDesc = $yEvento - 10;
            foreach ($descripcionLineas as $lineaDesc) {
                if ($yDesc < 130) {
                    break;
                }
                $ops[] = "BT";
                $ops[] = "0.267 0.275 0.318 rg";
                $ops[] = "/F1 11 Tf";
                $ops[] = "70 {$yDesc} Td";
                $ops[] = "({$lineaDesc}) Tj";
                $ops[] = "ET";
                $yDesc -= 17;
            }
        }

        $ops[] = "0.773 0.800 0.882 RG";
        $ops[] = "1 w";
        $ops[] = "70 110 m 542 110 l S";

        $ops[] = "BT";
        $ops[] = "0.267 0.275 0.318 rg";
        $ops[] = "/F1 11 Tf";
        $ops[] = "70 84 Td";
        $ops[] = "({$fecha}) Tj";
        $ops[] = "ET";

        $ops[] = "BT";
        $ops[] = "0.118 0.227 0.541 rg";
        $ops[] = "/F2 11 Tf";
        $ops[] = "390 84 Td";
        $ops[] = "({$folio}) Tj";
        $ops[] = "ET";

        $stream = implode("\n", $ops);
        $len = strlen($stream);

        $obj1 = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $obj2 = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $obj3 = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> >>\nendobj\n";
        $obj4 = "4 0 obj\n<< /Length {$len} >>\nstream\n{$stream}\nendstream\nendobj\n";
        $obj5 = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
        $obj6 = "6 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ([$obj1, $obj2, $obj3, $obj4, $obj5, $obj6] as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 7\n0000000000 65535 f \n";
        for ($i = 1; $i <= 6; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size 7 /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}