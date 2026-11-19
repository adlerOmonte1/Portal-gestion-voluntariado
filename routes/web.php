<?php
use App\Http\Controllers\Admin;
use App\Http\Controllers\Coordinador;
use App\Http\Controllers\VerificacionController;
use App\Http\Controllers\Voluntario;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InicioController;

Route::get('/', [InicioController::class, 'index'])->name('home');

// verificacion publica de constancias, no necesita iniciar sesion
Route::get('verificar', [VerificacionController::class, 'index'])->name('verificar');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('rol:administrador')->group(function () {
        Route::resource('organizaciones', Admin\OrganizacionController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::patch('organizaciones/{id}/estado', [Admin\OrganizacionController::class, 'cambiarEstado'])->name('organizaciones.estado');

        Route::resource('coordinadores', Admin\CoordinadorController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::patch('coordinadores/{id}/estado', [Admin\CoordinadorController::class, 'cambiarEstado'])->name('coordinadores.estado');

        Route::resource('habilidades', Admin\HabilidadController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('intereses', Admin\InteresController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::get('voluntarios', [Admin\VoluntarioController::class, 'index'])->name('voluntarios.index');
    });
    Route::prefix('coordinador')->name('coordinador.')->middleware('rol:coordinador')->group(function () {
        Route::resource('convocatorias', Coordinador\ConvocatoriaController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::patch('convocatorias/{convocatoria}/estado', [Coordinador\ConvocatoriaController::class, 'cambiarEstado'])->name('convocatorias.estado');

        Route::resource('postulaciones', Coordinador\PostulacionController::class)->only(['index', 'show', 'update']);
        Route::resource('asistencias', Coordinador\AsistenciaController::class)->only(['index', 'store']);
    });

    Route::prefix('voluntario')->name('voluntario.')->middleware('rol:voluntario')->group(function () {
        Route::singleton('perfil', Voluntario\PerfilController::class)->only(['edit', 'update']);
        Route::resource('convocatorias', Voluntario\ConvocatoriaController::class)->only(['index', 'show']);
        Route::resource('postulaciones', Voluntario\PostulacionController::class)->only(['index', 'store', 'destroy']);
        Route::resource('constancias', Voluntario\ConstanciaController::class)->only(['index', 'store', 'show']);
    });
});

require __DIR__.'/settings.php';