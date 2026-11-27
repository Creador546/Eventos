<?php

namespace Tests\Feature;

use App\Models\Asistencia;
use App\Models\Certificado;
use App\Models\Evento;
use App\Models\Inscripcion;
use App\Models\Usuario;
use Database\Seeders\CertificadoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CertificadoTest extends TestCase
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

    private function evento(Usuario $organizador, string $estado = 'Activo'): Evento
    {
        $categoria = DB::table('categorias')->insertGetId(['nombre' => 'Taller']);

        return Evento::create([
            'id_usuario_creador' => $organizador->id_usuario,
            'id_categoria' => $categoria,
            'nombre' => 'Taller de prueba',
            'fecha' => '2026-11-20',
            'hora' => '10:00',
            'lugar' => 'Aula 1',
            'cupo_maximo' => 20,
            'estado' => $estado,
        ]);
    }

    private function inscripcion(Evento $evento, Usuario $estudiante, bool $presente): Asistencia
    {
        $inscripcion = Inscripcion::create([
            'id_usuario' => $estudiante->id_usuario,
            'id_evento' => $evento->id_evento,
            'fecha_inscripcion' => now(),
            'estado' => 'Inscrito',
        ]);

        return Asistencia::create([
            'id_inscripcion' => $inscripcion->id_inscripcion,
            'id_usuario_registro' => $evento->id_usuario_creador,
            'presente' => $presente,
            'fecha_registro' => now(),
        ]);
    }

    public function test_se_emite_al_finalizar_y_solo_descarga_el_estudiante_presente(): void
    {
        $organizador = $this->usuario(2, 'organizador@test.edu');
        $estudiante = $this->usuario(3, 'estudiante@test.edu');
        $otroEstudiante = $this->usuario(3, 'otro@test.edu');
        $evento = $this->evento($organizador);
        $asistencia = $this->inscripcion($evento, $estudiante, true);

        $this->actingAs($estudiante)->get(route('certificados.index'))
            ->assertOk()->assertSee('Aún no tienes certificados emitidos');
        $this->assertDatabaseMissing('certificados', ['id_asistencia' => $asistencia->id_asistencia]);

        $this->actingAs($organizador)->put(route('organizador.eventos.update', $evento->id_evento), [
            'nombre' => $evento->nombre,
            'id_categoria' => $evento->id_categoria,
            'fecha' => $evento->fecha,
            'hora' => '10:00',
            'lugar' => $evento->lugar,
            'cupo' => $evento->cupo_maximo,
            'estado' => 'Finalizado',
        ])->assertRedirect(route('organizador.eventos.index'));

        $certificado = Certificado::where('id_asistencia', $asistencia->id_asistencia)->firstOrFail();
        $this->actingAs($estudiante)->get(route('certificados.index'))->assertOk()->assertSee('Taller de prueba');
        $respuesta = $this->get(route('certificados.descargar', $certificado));
        $respuesta->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $respuesta->getContent());
        $this->assertStringContainsString('/MediaBox [0 0 842 595]', $respuesta->getContent());
        $this->assertStringContainsString('Certificado de Asistencia', $respuesta->getContent());
        $this->assertStringContainsString('Folio CERT-', $respuesta->getContent());
        $this->get(route('certificados.show', $certificado))->assertOk();

        $this->actingAs($otroEstudiante)->get(route('certificados.descargar', $certificado))->assertForbidden();
        $this->get(route('certificados.show', $certificado))->assertForbidden();
        $this->actingAs($organizador)->get(route('certificados.descargar', $certificado))->assertForbidden();
    }

    public function test_no_se_emite_para_ausente_y_un_certificado_antiguo_no_se_descarga_antes_de_finalizar(): void
    {
        $organizador = $this->usuario(2, 'organizador@test.edu');
        $estudiante = $this->usuario(3, 'estudiante@test.edu');
        $ausente = $this->usuario(3, 'ausente@test.edu');
        $evento = $this->evento($organizador);
        $asistenciaPresente = $this->inscripcion($evento, $estudiante, true);
        $asistenciaAusente = $this->inscripcion($evento, $ausente, false);

        $antiguo = Certificado::create([
            'id_asistencia' => $asistenciaPresente->id_asistencia,
            'fecha_emision' => now(),
            'archivo_pdf' => 'certificados/antiguo.pdf',
        ]);
        $this->actingAs($estudiante)->get(route('certificados.descargar', $antiguo))->assertForbidden();
        $this->get(route('certificados.show', $antiguo))->assertForbidden();
        $this->get(route('inscripciones.index'))
            ->assertSee('Aún no tienes certificados emitidos')
            ->assertDontSee('CERT-2024-8841-TECH');

        $evento->update(['estado' => 'Finalizado']);
        $this->actingAs($ausente)->get(route('certificados.index'))->assertSee('Aún no tienes certificados emitidos');
        $this->assertDatabaseMissing('certificados', ['id_asistencia' => $asistenciaAusente->id_asistencia]);
    }

    public function test_administrador_y_seeder_respetan_el_cierre_del_evento(): void
    {
        $admin = $this->usuario(1, 'admin@test.edu');
        $organizador = $this->usuario(2, 'organizador@test.edu');
        $estudiante = $this->usuario(3, 'estudiante@test.edu');
        $evento = $this->evento($organizador);
        $asistencia = $this->inscripcion($evento, $estudiante, false);

        app(CertificadoSeeder::class)->run();
        $this->assertDatabaseCount('certificados', 0);

        $this->actingAs($admin)->post(route('asistencias.store', $asistencia->id_inscripcion), [
            'presente' => 1,
            'id_usuario_registro' => $admin->id_usuario,
        ])->assertRedirect();
        $this->assertDatabaseCount('certificados', 0);

        $this->put(route('eventos.update', $evento->id_evento), [
            'nombre' => $evento->nombre,
            'id_categoria' => $evento->id_categoria,
            'fecha' => $evento->fecha,
            'hora' => '10:00',
            'lugar' => $evento->lugar,
            'cupo' => $evento->cupo_maximo,
            'estado' => 'Finalizado',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('certificados', ['id_asistencia' => $asistencia->id_asistencia]);
        $this->get(route('admin.reportes.index'))->assertOk();
        app(CertificadoSeeder::class)->run();
        $this->assertDatabaseCount('certificados', 1);
    }
}
