<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\InscripcionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenciaController;

// Redirección según rol del usuario autenticado
Route::get('/home', function () {
    return match ((int) auth()->user()->id_rol) {
        1 => redirect()->route('admin.dashboard'),
        2 => redirect()->route('organizador.eventos.index'),
        3 => redirect()->route('estudiante.dashboard'),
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
    Route::get('/admin/panel', function () {
        return view('admin.admin_dashboard');
    })->name('admin.dashboard');

    Route::get('/organizador/eventos', function () {
        return view('organizador.eventos');
    })->name('organizador.eventos.index');

    Route::get('/estudiante', [EventoController::class, 'dashboardEstudiante'])
        ->name('estudiante.dashboard');

    Route::get('/eventos/{id}', [EventoController::class, 'show'])->name('eventos.show');
    Route::post('/eventos', [EventoController::class, 'store'])->name('eventos.store');
    Route::put('/eventos/{id}', [EventoController::class, 'update'])->name('eventos.update');
    Route::delete('/eventos/{id}', [EventoController::class, 'destroy'])->name('eventos.destroy');
    
 // Inscripciones 

Route::get('/inscripciones', [InscripcionController::class, 'index'])->name('inscripciones.index');
Route::get('/eventos/{id}/inscritos', [InscripcionController::class, 'inscritosPorEvento'])->name('eventos.inscritos');
Route::post('/eventos/{id}/inscribirse', [InscripcionController::class, 'store'])->name('inscripciones.store');
Route::delete('/inscripciones/{id}', [InscripcionController::class, 'destroy'])->name('inscripciones.destroy');

// Asistencias
Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
Route::get('/eventos/{id}/asistencia', [AsistenciaController::class, 'index'])->name('eventos.asistencia');
Route::post('/asistencias/{idInscripcion}', [AsistenciaController::class, 'store'])->name('asistencias.store');
    
// Certificados
    Route::get('/certificados', [CertificadoController::class, 'index'])->name('certificados.index');
    Route::get('/certificados/{certificado}', [CertificadoController::class, 'show'])->name('certificados.show');
    Route::get('/certificados/{certificado}/descargar', [CertificadoController::class, 'descargar'])->name('certificados.descargar');
    Route::post('/asistencias/{id}/certificado', [CertificadoController::class, 'store'])->name('certificados.store');
});