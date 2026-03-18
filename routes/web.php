<?php

use App\Http\Controllers\PenggunaAssetController;
use App\Http\Controllers\PerawatanController;
use App\Http\Controllers\PeriperalController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');

Route::get('/dashboard', [PenggunaAssetController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/pengguna_asset/{id}', [
        PenggunaAssetController::class,
        'show',
    ])->name('pengguna.detail');
    Route::get('/periperal', [PeriperalController::class, 'index'])->name(
        'periperal.index',
    );
    Route::get('/periperal/create', [
        PeriperalController::class,
        'create',
    ])->name('periperal.create');
    Route::get('/periperal/{id}', [PeriperalController::class, 'show'])->name(
        'periperal.show',
    );
    Route::post('/periperal', [PeriperalController::class, 'store'])->name(
        'periperal.store',
    );
    Route::get('/periperal/edit/{id}', [
        PeriperalController::class,
        'edit',
    ])->name('periperal.edit');
    Route::put('/periperal/edit/{id}', [
        PeriperalController::class,
        'update',
    ])->name('periperal.update');
    Route::get('/maintenance_log', [PerawatanController::class, 'index'])->name(
        'maintenance.index',
    );
    Route::get('/maintenance_log/new-maintenance/{asset}', [
        PerawatanController::class,
        'create',
    ])->name('maintenance.create');
    Route::post('/maintenance_log', [
        PerawatanController::class,
        'store',
    ])->name('maintenance.store');
});

Route::get('/get', [WelcomeController::class, 'index'])->withoutMiddleware(
    VerifyCsrfToken::class,
);

require __DIR__ . '/auth.php';
