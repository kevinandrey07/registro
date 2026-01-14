<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Registro\PersonalController;
use App\Http\Controllers\Registro\PersonalStatsController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ✅ ESTADÍSTICAS (DEBEN IR ARRIBA)
    |--------------------------------------------------------------------------
    */
    Route::get('/personal/estadisticas', [PersonalStatsController::class, 'index'])
        ->name('personal.stats');

    Route::get('/personal/estadisticas/chart-activos', [PersonalStatsController::class, 'chartActivos'])
        ->name('personal.stats.chartActivos');

    /*
    |--------------------------------------------------------------------------
    | ✅ CRUD PERSONAL
    |--------------------------------------------------------------------------
    */
    Route::get('/personal', [PersonalController::class, 'index'])->name('personal.index');
    Route::post('/personal', [PersonalController::class, 'store'])->name('personal.store');

    // 👇 IMPORTANTE: Solo números, así "estadisticas" NO cae aquí
    Route::get('/personal/{personal}', [PersonalController::class, 'show'])
        ->whereNumber('personal')
        ->name('personal.show');

    Route::put('/personal/{personal}', [PersonalController::class, 'update'])
        ->whereNumber('personal')
        ->name('personal.update');

    Route::put('/personal/{personal}/estado', [PersonalController::class, 'updateEstado'])
        ->whereNumber('personal')
        ->name('personal.updateEstado');
});
