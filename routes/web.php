<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperationalController;

// Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// QR traceability publik
Route::get('/q/{batch_code}',
    [OperationalController::class, 'publicTraceability']
)->name('traceability.public');

// LOGIN
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

});

// AUTHENTICATED
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ADMIN DAN PETUGAS
    Route::middleware('role:admin,petugas')->group(function () {

        // PETANI
        Route::get('/farmers', [OperationalController::class, 'farmers'])
            ->name('farmers.index');

        Route::post('/farmers', [OperationalController::class, 'farmerStore'])
            ->name('farmers.store');

        Route::get('/farmers/{farmer}/edit', [OperationalController::class, 'farmerEdit'])
            ->name('farmers.edit');

        Route::put('/farmers/{farmer}', [OperationalController::class, 'farmerUpdate'])
            ->name('farmers.update');

        Route::delete('/farmers/{farmer}', [OperationalController::class, 'farmerDestroy'])
            ->name('farmers.destroy');

        // MUTU
        Route::get('/quality', [OperationalController::class, 'quality'])
            ->name('quality.index');

        Route::post('/quality', [OperationalController::class, 'qualityStore'])
            ->name('quality.store');

        // DISTRIBUSI
        Route::post('/distributions', [OperationalController::class, 'distributionStore'])
            ->name('distributions.store');

        // MOV
        Route::get('/mov', [OperationalController::class, 'mov'])
            ->name('mov.index');

        Route::put('/mov/{indicator}', [OperationalController::class, 'movUpdate'])
            ->name('mov.update');

        // LAPORAN
        Route::get('/reports', [OperationalController::class, 'reports'])
            ->name('reports.index');
    });

    // ADMIN, PETUGAS, PETANI
    Route::middleware('role:admin,petugas,petani')->group(function () {

        Route::get('/harvests', [OperationalController::class, 'harvests'])
            ->name('harvests.index');

        Route::post('/harvests', [OperationalController::class, 'harvestStore'])
            ->name('harvests.store');

        Route::post('/harvests/offline-sync',
            [OperationalController::class, 'syncOfflineHarvests']
        )->name('harvests.offline-sync');

        Route::get('/transactions', [OperationalController::class, 'transactions'])
            ->name('transactions.index');

        Route::get('/payments', [OperationalController::class, 'payments'])
            ->name('payments.index');
    });

    // ADMIN DAN PETUGAS
    Route::middleware('role:admin,petugas')->group(function () {

        Route::post('/transactions',
            [OperationalController::class, 'transactionStore']
        )->name('transactions.store');

        Route::post('/payments',
            [OperationalController::class, 'paymentStore']
        )->name('payments.store');
    });

    // STOK: ADMIN, PETUGAS, EKSPORTIR
    Route::middleware('role:admin,petugas,eksportir')->group(function () {

        Route::get('/inventory', [OperationalController::class, 'inventory'])
            ->name('inventory.index');

    });

    // TRACEABILITY
    Route::middleware('role:admin,petugas,eksportir')->group(function () {

        Route::get('/traceability', [OperationalController::class, 'traceability'])
            ->name('traceability.index');

    });

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
