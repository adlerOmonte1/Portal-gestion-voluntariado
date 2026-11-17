<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Coordinador;
use App\Http\Controllers\VerificacionController;
use App\Http\Controllers\Voluntario;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// verificacion publica de constancias, no necesita iniciar sesion
Route::get('verificar', [VerificacionController::class, 'index'])->name('verificar');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('rol:administrador')->group(function () {
        Route::resource('organizaciones', Admin\OrganizacionController::class)->only(['index', 'create', 'store']);
        Route::resource('coordinadores', Admin\CoordinadorController::class)->only(['index', 'create', 'store']);
    });

    Route::prefix('coordinador')->name('coordinador.')->middleware('rol:coordinador')->group(function () {
        Route::resource('convocatorias', Coordinador\ConvocatoriaController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::patch('convocatorias/{convocatoria}/estado', [Coordinador\ConvocatoriaController::class, 'cambiarEstado'])->name('convocatorias.estado');

        Route::resource('postulaciones', Coordinador\PostulacionController::class)->only(['index', 'update']);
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