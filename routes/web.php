
<?php

use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\OrganizadorController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Redirección según rol del usuario autenticado
Route::get('/home', function () {
    $usuario = auth()->user();

    return match (true) {
        $usuario->tieneRol('Administrador', 1) => redirect()->route('admin.dashboard'),
        $usuario->tieneRol('Organizador', 2) => redirect()->route('organizador.eventos.index'),
        default => redirect()->route('estudiante.dashboard'),
    };
})->middleware('auth')->name('home');

// Autenticación (página principal = login)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Rutas protegidas por sesión
Route::middleware('auth')->group(function () {
    Route::middleware('role:Administrador|1')->group(function () {
        Route::get('/admin/panel', fn () => view('admin.admin_dashboard'))->name('admin.dashboard');
        Route::get('/admin/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/admin/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::put('/admin/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::patch('/admin/usuarios/{usuario}/estado', [UsuarioController::class, 'toggleEstado'])->name('usuarios.estado');
        Route::delete('/admin/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
        Route::get('/admin/reportes', [ReporteController::class, 'index'])->name('admin.reportes.index');
        Route::get('/admin/reportes/pdf', [ReporteController::class, 'pdf'])->name('admin.reportes.pdf');

        Route::post('/eventos', [EventoController::class, 'store'])->name('eventos.store');
        Route::put('/eventos/{id}', [EventoController::class, 'update'])->name('eventos.update');
        Route::delete('/eventos/{id}', [EventoController::class, 'destroy'])->name('eventos.destroy');
        Route::get('/eventos/{id}/inscritos', [InscripcionController::class, 'inscritosPorEvento'])->name('eventos.inscritos');
        Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
        Route::get('/eventos/{id}/asistencia', [AsistenciaController::class, 'index'])->name('eventos.asistencia');
        Route::post('/asistencias/{idInscripcion}', [AsistenciaController::class, 'store'])->name('asistencias.store');
    });

    Route::middleware('role:Organizador|2')->group(function () {
        Route::get('/organizador/eventos', [OrganizadorController::class, 'index'])->name('organizador.eventos.index');
        Route::post('/organizador/eventos', [OrganizadorController::class, 'store'])->name('organizador.eventos.store');
        Route::put('/organizador/eventos/{id}', [OrganizadorController::class, 'update'])->name('organizador.eventos.update');
        Route::get('/organizador/eventos/{id}/inscritos', [OrganizadorController::class, 'inscritos'])->name('organizador.eventos.inscritos');
        Route::post('/organizador/eventos/{id}/inscritos/{inscripcion}/asistencia', [OrganizadorController::class, 'asistencia'])->name('organizador.eventos.asistencia');
    });

    Route::middleware('role:Estudiante|3')->group(function () {
        Route::get('/estudiante', [EventoController::class, 'dashboardEstudiante'])->name('estudiante.dashboard');
        Route::get('/eventos/{id}', [EventoController::class, 'show'])->name('eventos.show');
        Route::get('/inscripciones', [InscripcionController::class, 'index'])->name('inscripciones.index');
        Route::post('/eventos/{id}/inscribirse', [InscripcionController::class, 'store'])->name('inscripciones.store');
        Route::delete('/inscripciones/{id}', [InscripcionController::class, 'destroy'])->name('inscripciones.destroy');
        Route::get('/certificados', [CertificadoController::class, 'index'])->name('certificados.index');
        Route::get('/certificados/{certificado}', [CertificadoController::class, 'imprimir'])->name('certificados.show');
        Route::get('/certificados/{certificado}/descargar', [CertificadoController::class, 'descargar'])->name('certificados.descargar');
    });
});
