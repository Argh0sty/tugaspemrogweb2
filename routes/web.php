<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\InventarisLaporanController;
use App\Http\Controllers\InventarisAdminController;
use App\Http\Controllers\TugasMandiriAuthController;

Route::get('/', function () {
    return view('welcome');
});

// ============================================================
// ROUTE TUGAS CONTOH (Latihan 17 sesuai Modul: /laporan)
// ============================================================
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// ============================================================
// ROUTE TUGAS MANDIRI (Tugas 17: /inventaris)
// ============================================================
Route::prefix('inventaris')->group(function () {
    Route::get('/', function () {
        return auth()->check()
            ? redirect('/inventaris/admin')
            : redirect('/inventaris/login');
    });

    Route::get('/login', [TugasMandiriAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [TugasMandiriAuthController::class, 'login']);
    Route::post('/logout', [TugasMandiriAuthController::class, 'logout'])->middleware('auth');

    Route::prefix('admin')->middleware('auth')->group(function () {
        Route::get('/', [InventarisAdminController::class, 'dashboard']);

        Route::get('/stok', [InventarisAdminController::class, 'index']);
        Route::get('/stok/{kode}', [InventarisAdminController::class, 'show']);
        Route::post('/stok', [InventarisAdminController::class, 'store']);
        Route::put('/stok/{item}', [InventarisAdminController::class, 'update']);
        Route::delete('/stok/{item}', [InventarisAdminController::class, 'destroy']);

        Route::get('/atribut', [InventarisAdminController::class, 'attributesIndex']);
        Route::post('/atribut', [InventarisAdminController::class, 'attributesStore']);
        Route::delete('/atribut/{attribute}', [InventarisAdminController::class, 'attributesDestroy']);

        Route::get('/laporan', [InventarisLaporanController::class, 'index']);
        Route::get('/laporan/pdf', [InventarisLaporanController::class, 'exportPdf']);
        Route::get('/laporan/excel', [InventarisLaporanController::class, 'exportExcel']);
    });
});
