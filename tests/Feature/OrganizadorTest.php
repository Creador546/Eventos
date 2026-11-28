<?php

namespace Tests\Feature;

use App\Models\Asistencia;
use App\Models\Evento;
use App\Models\Inscripcion;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrganizadorTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(int $rol, string $correo): Usuario
    {
        DB::table('roles')->insertOrIgnore(['id_rol' => $rol, 'nombre' => "Rol {$rol}"]);

        return Usuario::create([
            'id_rol' => $rol,
            'nombre' => 'Usuario de prueba',
            'correo' => $correo,
            'contrasena' => bcrypt('clave-segura'),
            'estado' => 1,
        ]);
    }

    private function categoria(): int
    {
        return DB::table('categorias')->insertGetId(['nombre' => 'Taller']);
    }

    private function evento(Usuario $creador, int $categoria): Evento
    {
        return Evento::create([
            'id_usuario_creador' => $creador->id_usuario,
            'id_categoria' => $categoria,
            'nombre' => 'Taller de prueba',
            'descripcion' => 'Descripción',
            'fecha' => '2026-12-20',
            'hora' => '10:00',
            'lugar' => 'Aula 1',
            'cupo_maximo' => 20,
            'estado' => 'Activo',
        ]);
    }

    public function test_cada_rol_accede_solo_a_su_seccion(): void
    {
        $admin = $this->usuario(1, 'admin@test.edu');
        $organizador = $this->usuario(2, 'organizador@test.edu');
        $estudiante = $this->usuario(3, 'estudiante@test.edu');

        $this->actingAs($admin)->get(route('organizador.eventos.index'))->assertForbidden();
        $this->actingAs($organizador)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($organizador)->get(route('estudiante.dashboard'))->assertForbidden();
        $this->actingAs($estudiante)->get(route('organizador.eventos.index'))->assertForbidden();
    }

    public function test_organizador_solo_gestiona_sus_eventos(): void
    {
        $organizador = $this->usuario(2, 'organizador@test.edu');
        $otro = $this->usuario(2, 'otro@test.edu');
        $categoria = $this->categoria();
        $propio = $this->evento($organizador, $categoria);
        $ajeno = $this->evento($otro, $categoria);

        $this->actingAs($organizador)->get(route('organizador.eventos.index'))
            ->assertOk()
            ->assertSee('Taller de prueba')
            ->assertSee('Nuevo evento')
            ->assertSee('inputBuscarEvento')
            ->assertDontSee('Eliminar evento')
            ->assertDontSee('/admin/usuarios');
        $this->get(route('organizador.eventos.inscritos', $ajeno->id_evento))->assertNotFound();
        $this->delete("/organizador/eventos/{$ajeno->id_evento}")->assertStatus(405);
        $this->put(route('organizador.eventos.update', $ajeno->id_evento), [])->assertNotFound();
        $this->assertDatabaseHas('eventos', ['id_evento' => $propio->id_evento]);
        $this->assertDatabaseHas('eventos', ['id_evento' => $ajeno->id_evento]);
    }

    public function test_organizador_registra_asistencia_solo_en_su_evento(): void
    {
        $organizador = $this->usuario(2, 'organizador@test.edu');
        $otro = $this->usuario(2, 'otro@test.edu');
        $estudiante = $this->usuario(3, 'estudiante@test.edu');
        $categoria = $this->categoria();
        $propio = $this->evento($organizador, $categoria);
        $ajeno = $this->evento($otro, $categoria);
        $inscripcion = Inscripcion::create([
            'id_usuario' => $estudiante->id_usuario,
            'id_evento' => $propio->id_evento,
            'fecha_inscripcion' => now(),
            'estado' => 'Inscrito',
        ]);

        $this->actingAs($organizador)
            ->post(route('organizador.eventos.asistencia', [$propio->id_evento, $inscripcion->id_inscripcion]), ['presente' => 1])
            ->assertRedirect();
        $this->assertDatabaseHas('asistencias', [
            'id_inscripcion' => $inscripcion->id_inscripcion,
            'id_usuario_registro' => $organizador->id_usuario,
            'presente' => 1,
        ]);

        $this->post(route('organizador.eventos.asistencia', [$ajeno->id_evento, $inscripcion->id_inscripcion]), ['presente' => 0])
            ->assertNotFound();
        $this->assertTrue((bool) Asistencia::where('id_inscripcion', $inscripcion->id_inscripcion)->value('presente'));
    }

    public function test_creacion_edicion_y_limite_de_cupo(): void
    {
        $organizador = $this->usuario(2, 'organizador@test.edu');
        $estudiante = $this->usuario(3, 'estudiante@test.edu');
        $otroEstudiante = $this->usuario(3, 'otro-estudiante@test.edu');
        $categoria = $this->categoria();
        $datos = [
            'nombre' => 'Nuevo seminario',
            'descripcion' => 'Prueba de organización',
            'id_categoria' => $categoria,
            'fecha' => '2026-12-20',
            'hora' => '10:00',
            'lugar' => 'Auditorio',
            'cupo' => 2,
            'estado' => 'Activo',
        ];

        $this->actingAs($organizador)->post(route('organizador.eventos.store'), $datos)
            ->assertRedirect(route('organizador.eventos.index'));
        $evento = Evento::where('nombre', 'Nuevo seminario')->firstOrFail();
        $this->assertSame($organizador->id_usuario, $evento->id_usuario_creador);

        Inscripcion::create([
            'id_usuario' => $estudiante->id_usuario,
            'id_evento' => $evento->id_evento,
            'fecha_inscripcion' => now(),
            'estado' => 'Inscrito',
        ]);
        Inscripcion::create([
            'id_usuario' => $otroEstudiante->id_usuario,
            'id_evento' => $evento->id_evento,
            'fecha_inscripcion' => now(),
            'estado' => 'Inscrito',
        ]);
        $this->put(route('organizador.eventos.update', $evento->id_evento), array_merge($datos, ['cupo' => 1]))
            ->assertSessionHasErrors('cupo');
        $this->put(route('organizador.eventos.update', $evento->id_evento), array_merge($datos, ['cupo' => 2, 'estado' => 'Inactivo']))
            ->assertRedirect(route('organizador.eventos.index'));
        $this->assertDatabaseHas('eventos', ['id_evento' => $evento->id_evento, 'cupo_maximo' => 2, 'estado' => 'Inactivo']);
        $this->delete("/organizador/eventos/{$evento->id_evento}")->assertStatus(405);
        $this->assertDatabaseHas('eventos', ['id_evento' => $evento->id_evento]);
    }

    public function test_los_eventos_nuevos_siempre_son_activos_y_no_admiten_fechas_pasadas(): void
    {
        $organizador = $this->usuario(2, 'organizador-fecha@test.edu');
        $categoria = $this->categoria();
        $datos = [
            'nombre' => 'Evento con estado inicial',
            'descripcion' => 'Prueba',
            'id_categoria' => $categoria,
            'fecha' => now()->addDay()->toDateString(),
            'hora' => '10:00',
            'lugar' => 'Auditorio',
            'cupo' => 30,
            'estado' => 'Cancelado',
        ];

        $this->actingAs($organizador)
            ->post(route('organizador.eventos.store'), $datos)
            ->assertRedirect(route('organizador.eventos.index'));
        $this->assertDatabaseHas('eventos', [
            'nombre' => 'Evento con estado inicial',
            'estado' => 'Activo',
        ]);

        $this->post(route('organizador.eventos.store'), array_merge($datos, [
            'nombre' => 'Evento pasado',
            'fecha' => now()->subDay()->toDateString(),
        ]))->assertSessionHasErrors('fecha');
        $this->assertDatabaseMissing('eventos', ['nombre' => 'Evento pasado']);
    }
}
