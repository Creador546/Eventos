<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Evento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.reportes', $this->datosReporte($request));
    }

    public function pdf(Request $request)
    {
        $datos = $this->datosReporte($request);
        $fecha = now()->format('Y-m-d_H-i');

        return response($this->construirPdf($datos), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"reporte-eventos-{$fecha}.pdf\"",
        ]);
    }

    private function datosReporte(Request $request): array
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:150'],
            'categoria' => ['nullable', 'integer', 'exists:categorias,id_categoria'],
            'estado' => ['nullable', Rule::in(['Activo', 'Inactivo', 'Finalizado', 'Cancelado'])],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $eventos = Evento::query()
            ->with('categoria')
            ->withCount([
                'inscripciones as total_inscritos' => fn ($query) => $query->where('estado', 'Inscrito'),
                'inscripciones as asistencias_confirmadas' => fn ($query) => $query
                    ->where('estado', 'Inscrito')
                    ->whereHas('asistencia', fn ($asistencia) => $asistencia->where('presente', true)),
                'inscripciones as certificados_emitidos' => fn ($query) => $query
                    ->where('estado', 'Inscrito')
                    ->whereHas('asistencia', fn ($asistencia) => $asistencia
                        ->where('presente', true)
                        ->whereHas('certificado')),
            ])
            ->when($filtros['buscar'] ?? null, function ($query, $buscar) {
                $query->where(function ($eventos) use ($buscar) {
                    $eventos->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('lugar', 'like', "%{$buscar}%")
                        ->orWhereHas('categoria', fn ($categoria) => $categoria->where('nombre', 'like', "%{$buscar}%"));
                });
            })
            ->when($filtros['categoria'] ?? null, fn ($query, $categoria) => $query->where('id_categoria', $categoria))
            ->when($filtros['estado'] ?? null, fn ($query, $estado) => $query->where('estado', $estado))
            ->when($filtros['desde'] ?? null, fn ($query, $desde) => $query->whereDate('fecha', '>=', $desde))
            ->when($filtros['hasta'] ?? null, fn ($query, $hasta) => $query->whereDate('fecha', '<=', $hasta))
            ->orderByDesc('fecha')
            ->orderByDesc('id_evento')
            ->get();

        $totalEventos = $eventos->count();
        $totalInscritos = (int) $eventos->sum('total_inscritos');
        $totalAsistencias = (int) $eventos->sum('asistencias_confirmadas');
        $totalCertificados = (int) $eventos->sum('certificados_emitidos');
        $cupoTotal = (int) $eventos->sum('cupo_maximo');

        $porcentajeAforo = $cupoTotal > 0 ? round(($totalInscritos / $cupoTotal) * 100, 1) : 0;
        $porcentajeAsistencia = $totalInscritos > 0 ? round(($totalAsistencias / $totalInscritos) * 100, 1) : 0;
        $porcentajeCertificados = $totalAsistencias > 0 ? round(($totalCertificados / $totalAsistencias) * 100, 1) : 0;

        $coloresEstado = [
            'Activo' => '#2563eb',
            'Inactivo' => '#64748b',
            'Finalizado' => '#059669',
            'Cancelado' => '#dc2626',
        ];
        $eventosPorEstado = collect(array_keys($coloresEstado))->map(function ($estado) use ($eventos, $coloresEstado) {
            return [
                'nombre' => $estado,
                'cantidad' => $eventos->where('estado', $estado)->count(),
                'color' => $coloresEstado[$estado],
            ];
        })->filter(fn ($estado) => $estado['cantidad'] > 0)->values();

        $eventosDestacados = $eventos->sortByDesc('total_inscritos')->take(5)->values();
        $maximoInscritos = max(1, (int) $eventosDestacados->max('total_inscritos'));
        $categorias = Categoria::orderBy('nombre')->get();

        return compact(
            'eventos', 'filtros', 'totalEventos', 'totalInscritos', 'totalAsistencias',
            'totalCertificados', 'porcentajeAforo', 'porcentajeAsistencia',
            'porcentajeCertificados', 'eventosPorEstado', 'eventosDestacados',
            'maximoInscritos', 'categorias'
        );
    }

    private function construirPdf(array $datos): string
    {
        $paginas = [$this->paginaResumenPdf($datos)];
        $filas = $datos['eventos']->chunk(21);

        if ($filas->isEmpty()) {
            $paginas[] = $this->paginaDetallePdf(collect(), 2);
        } else {
            foreach ($filas as $indice => $eventos) {
                $paginas[] = $this->paginaDetallePdf($eventos, $indice + 2);
            }
        }

        return $this->ensamblarPdf($paginas);
    }

    private function paginaResumenPdf(array $datos): string
    {
        $azul = '0.000 0.137 0.435';
        $azulClaro = '0.118 0.227 0.541';
        $gris = '0.275 0.310 0.345';
        $grisClaro = '0.941 0.949 0.961';
        $ops = ["{$azul} rg 0 540 842 55 re f"];
        $ops[] = $this->texto('PLATAFORMA DE EVENTOS ACADEMICOS', 42, 568, 18, true, '1 1 1');
        $ops[] = $this->texto('Reporte de eventos y analitica', 42, 548, 10, false, '0.86 0.90 1');
        $ops[] = $this->texto('Generado: ' . now()->format('d/m/Y H:i'), 640, 558, 9, false, '1 1 1');
        $ops[] = $this->texto($this->textoFiltrosPdf($datos), 42, 522, 9, false, $gris);
        $ops[] = '0.80 0.84 0.90 RG 0.7 w 42 511 m 800 511 l S';

        $tarjetas = [
            ['Eventos', $datos['totalEventos'], 'Eventos incluidos'],
            ['Inscritos', $datos['totalInscritos'], $datos['porcentajeAforo'] . '% de aforo'],
            ['Asistencias', $datos['totalAsistencias'], $datos['porcentajeAsistencia'] . '% de asistencia'],
            ['Certificados', $datos['totalCertificados'], $datos['porcentajeCertificados'] . '% certificados'],
        ];
        foreach ($tarjetas as $indice => [$titulo, $valor, $nota]) {
            $x = 42 + ($indice * 193);
            $ops[] = "{$grisClaro} rg {$x} 427 177 65 re f";
            $ops[] = "0.78 0.82 0.88 RG 0.5 w {$x} 427 177 65 re S";
            $ops[] = $this->texto($titulo, $x + 12, 475, 9, false, $gris);
            $ops[] = $this->texto((string) $valor, $x + 12, 448, 22, true, $azul);
            $ops[] = $this->texto($nota, $x + 12, 434, 8, false, $gris);
        }

        $ops[] = $this->texto('Distribucion por estado', 42, 397, 13, true, $azul);
        $ops[] = $this->texto('Cantidad de eventos segun su estado', 42, 383, 8, false, $gris);
        $coloresPdf = ['Activo' => '0.145 0.388 0.922', 'Inactivo' => '0.392 0.471 0.545', 'Finalizado' => '0.020 0.588 0.412', 'Cancelado' => '0.863 0.149 0.149'];
        foreach ($datos['eventosPorEstado'] as $indice => $estado) {
            $y = 350 - ($indice * 31);
            $ancho = 190 * ($estado['cantidad'] / max($datos['totalEventos'], 1));
            $ops[] = $this->texto($estado['nombre'], 42, $y + 5, 9, false, $gris);
            $ops[] = "0.90 0.92 0.95 rg 130 {$y} 190 16 re f";
            $ops[] = ($coloresPdf[$estado['nombre']] ?? $azulClaro) . " rg 130 {$y} {$ancho} 16 re f";
            $ops[] = $this->texto((string) $estado['cantidad'], 328, $y + 5, 9, true, $gris);
        }
        if ($datos['eventosPorEstado']->isEmpty()) {
            $ops[] = $this->texto('No hay eventos para representar.', 42, 340, 10, false, $gris);
        }

        $ops[] = $this->texto('Eventos con mayor demanda', 430, 397, 13, true, $azul);
        $ops[] = $this->texto('Inscripciones activas por evento', 430, 383, 8, false, $gris);
        foreach ($datos['eventosDestacados'] as $indice => $evento) {
            $y = 350 - ($indice * 31);
            $ancho = 150 * ($evento->total_inscritos / $datos['maximoInscritos']);
            $ops[] = $this->texto(Str::limit($evento->nombre, 27), 430, $y + 5, 8, false, $gris);
            $ops[] = "0.90 0.92 0.95 rg 570 {$y} 160 16 re f";
            $ops[] = "0.118 0.439 0.894 rg 570 {$y} {$ancho} 16 re f";
            $ops[] = $this->texto($evento->total_inscritos . ' inscritos', 738, $y + 5, 8, true, $gris);
        }
        if ($datos['eventosDestacados']->isEmpty()) {
            $ops[] = $this->texto('No hay eventos para representar.', 430, 340, 10, false, $gris);
        }

        $ops[] = '0.80 0.84 0.90 RG 0.7 w 42 76 m 800 76 l S';
        $ops[] = $this->texto('El detalle de eventos se encuentra en las paginas siguientes.', 42, 57, 9, false, $gris);
        $ops[] = $this->texto('Reporte institucional de eventos', 632, 57, 9, false, $gris);

        return implode("\n", $ops);
    }

    private function paginaDetallePdf($eventos, int $pagina): string
    {
        $azul = '0.000 0.137 0.435';
        $gris = '0.275 0.310 0.345';
        $ops = ["{$azul} rg 0 548 842 47 re f"];
        $ops[] = $this->texto('DETALLE DE EVENTOS', 42, 565, 16, true, '1 1 1');
        $ops[] = $this->texto('Pagina ' . $pagina, 748, 565, 9, false, '1 1 1');
        $ops[] = '0.90 0.92 0.95 rg 42 508 758 22 re f';
        $encabezados = [
            ['Evento y lugar', 48], ['Fecha', 295], ['Categoria', 362], ['Estado', 466],
            ['Cupo', 542], ['Inscritos', 603], ['Asist.', 670], ['Cert.', 733],
        ];
        foreach ($encabezados as [$texto, $x]) {
            $ops[] = $this->texto($texto, $x, 516, 8, true, $gris);
        }

        if ($eventos->isEmpty()) {
            $ops[] = $this->texto('No hay eventos que coincidan con los filtros seleccionados.', 48, 474, 11, false, $gris);
        }

        foreach ($eventos as $indice => $evento) {
            $y = 485 - ($indice * 20);
            if ($indice % 2 === 0) {
                $ops[] = "0.975 0.980 0.988 rg 42 " . ($y - 5) . ' 758 19 re f';
            }
            $ops[] = $this->texto(Str::limit($evento->nombre, 36), 48, $y + 3, 8, true, $azul);
            $ops[] = $this->texto(Str::limit($evento->lugar, 36), 48, $y - 7, 7, false, $gris);
            $ops[] = $this->texto(Carbon::parse($evento->fecha)->format('d/m/Y'), 295, $y, 8, false, $gris);
            $ops[] = $this->texto(Str::limit($evento->categoria?->nombre ?? 'Sin categoria', 16), 362, $y, 8, false, $gris);
            $ops[] = $this->texto($evento->estado, 466, $y, 8, false, $gris);
            $ops[] = $this->texto((string) $evento->cupo_maximo, 548, $y, 8, false, $gris);
            $ops[] = $this->texto((string) $evento->total_inscritos, 616, $y, 8, false, $gris);
            $ops[] = $this->texto((string) $evento->asistencias_confirmadas, 682, $y, 8, false, $gris);
            $ops[] = $this->texto((string) $evento->certificados_emitidos, 746, $y, 8, false, $gris);
        }

        $ops[] = '0.80 0.84 0.90 RG 0.7 w 42 45 m 800 45 l S';
        $ops[] = $this->texto('Plataforma de Eventos Academicos - Reporte filtrado', 42, 28, 8, false, $gris);

        return implode("\n", $ops);
    }

    private function textoFiltrosPdf(array $datos): string
    {
        $filtros = $datos['filtros'];
        $categoria = collect($datos['categorias'])->firstWhere('id_categoria', $filtros['categoria'] ?? null)?->nombre;
        $partes = array_filter([
            'Filtros aplicados:',
            ($filtros['buscar'] ?? null) ? 'Busqueda: ' . $filtros['buscar'] : null,
            $categoria ? 'Categoria: ' . $categoria : null,
            ($filtros['estado'] ?? null) ? 'Estado: ' . $filtros['estado'] : null,
            ($filtros['desde'] ?? null) ? 'Desde: ' . $filtros['desde'] : null,
            ($filtros['hasta'] ?? null) ? 'Hasta: ' . $filtros['hasta'] : null,
        ]);

        return count($partes) === 1 ? 'Filtros aplicados: todos los eventos' : implode(' | ', $partes);
    }

    private function texto(string $texto, float $x, float $y, float $tamano, bool $negrita, string $color): string
    {
        return sprintf(
            'BT %s rg /F%d %.1F Tf %.2F %.2F Td (%s) Tj ET',
            $color,
            $negrita ? 2 : 1,
            $tamano,
            $x,
            $y,
            $this->limpiarTextoPdf($texto)
        );
    }

    private function limpiarTextoPdf(string $texto): string
    {
        $texto = strtr($texto, ['‘' => "'", '’' => "'", '“' => '"', '”' => '"', '–' => '-', '—' => '-']);
        $codificado = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $texto);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $codificado !== false ? $codificado : $texto);
    }

    private function ensamblarPdf(array $paginas): string
    {
        $totalPaginas = count($paginas);
        $idPrimeraPagina = 3;
        $idFuenteNormal = $idPrimeraPagina + ($totalPaginas * 2);
        $idFuenteNegrita = $idFuenteNormal + 1;
        $objetos = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [' . implode(' ', array_map(fn ($indice) => ($idPrimeraPagina + ($indice * 2)) . ' 0 R', array_keys($paginas))) . "] /Count {$totalPaginas} >>",
        ];

        foreach ($paginas as $indice => $contenido) {
            $idPagina = $idPrimeraPagina + ($indice * 2);
            $idContenido = $idPagina + 1;
            $objetos[$idPagina] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Contents {$idContenido} 0 R /Resources << /Font << /F1 {$idFuenteNormal} 0 R /F2 {$idFuenteNegrita} 0 R >> >> >>";
            $objetos[$idContenido] = "<< /Length " . strlen($contenido) . " >>\nstream\n{$contenido}\nendstream";
        }
        $objetos[$idFuenteNormal] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objetos[$idFuenteNegrita] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        ksort($objetos);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objetos as $id => $objeto) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$objeto}\nendobj\n";
        }

        $inicioXref = strlen($pdf);
        $pdf .= 'xref' . "\n0 " . (count($objetos) + 1) . "\n0000000000 65535 f \n";
        for ($id = 1; $id <= count($objetos); $id++) {
            $pdf .= sprintf('%010d 00000 n ' . "\n", $offsets[$id]);
        }
        $pdf .= "trailer\n<< /Size " . (count($objetos) + 1) . " /Root 1 0 R >>\nstartxref\n{$inicioXref}\n%%EOF";

        return $pdf;
    }
}
