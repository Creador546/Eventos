<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReporteTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_reporte_filtra_eventos_y_descarga_un_pdf_con_graficos(): void
    {
        DB::table('roles')->insert([
            ['id_rol' => 1, 'nombre' => 'Rol 1'],
            ['id_rol' => 2, 'nombre' => 'Rol 2'],
        ]);
        $admin = Usuario::create([
            'id_rol' => 1,
            'nombre' => 'Administradora',
            'correo' => 'reportes-admin@test.edu',
            'contrasena' => bcrypt('clave-segura'),
            'estado' => 1,
        ]);
        $organizador = Usuario::create([
            'id_rol' => 2,
            'nombre' => 'Organizador',
            'correo' => 'reportes-organizador@test.edu',
            'contrasena' => bcrypt('clave-segura'),
            'estado' => 1,
        ]);
        $categoria = DB::table('categorias')->insertGetId(['nombre' => 'Congreso']);

        foreach ([['Activo vigente', 'Activo'], ['Cancelado histórico', 'Cancelado']] as [$nombre, $estado]) {
            Evento::create([
                'id_usuario_creador' => $organizador->id_usuario,
                'id_categoria' => $categoria,
                'nombre' => $nombre,
                'fecha' => now()->addDay()->toDateString(),
                'hora' => '10:00',
                'lugar' => 'Auditorio',
                'cupo_maximo' => 50,
                'estado' => $estado,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.reportes.index', ['estado' => 'Activo']))
            ->assertOk()
            ->assertSee('Activo vigente')
            ->assertDontSee('Cancelado histórico')
            ->assertSee('Distribución por estado')
            ->assertSee('Eventos con mayor demanda')
            ->assertSee('Descargar PDF');

        $this->get(route('admin.reportes.pdf', ['estado' => 'Activo']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'attachment; filename="reporte-eventos-' . now()->format('Y-m-d_H-i') . '.pdf"')
            ->assertSee('Reporte de eventos y analitica', false);
    }
}
