<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BastbController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DefectController;
use App\Http\Controllers\InboundController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OutboundController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('dashboard');
// });

// Halaman publik (khusus tamu yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('inventori/barang')->name('items.')->group(function () {
        Route::get('/', [ItemController::class, 'index'])->name('index');
        Route::post('/', [ItemController::class, 'store'])->name('store');
        Route::put('/{item}', [ItemController::class, 'update'])->name('update');
        Route::delete('/{item}', [ItemController::class, 'destroy'])->name('destroy');
    });

    Route::put('/inventori/inbound/{inbound}', [InboundController::class, 'update'])->name('inbound.update');
    Route::prefix('inventori')->group(function () {
        Route::get('/stok', [StockController::class, 'index'])->name('stock.index');

        Route::post('/inbound', [InboundController::class, 'store'])->name('inbound.store');
        Route::delete('/inbound/{inbound}', [InboundController::class, 'destroy'])->name('inbound.destroy');

        Route::post('/outbound', [OutboundController::class, 'store'])->name('outbound.store');
        Route::delete('/outbound/{outbound}', [OutboundController::class, 'destroy'])->name('outbound.destroy');

        Route::post('/defect', [DefectController::class, 'store'])->name('defect.store');
        Route::delete('/defect/{defect}', [DefectController::class, 'destroy'])->name('defect.destroy');

        Route::post('/opname', [StockController::class, 'storeOpname'])->name('opname.store');
        Route::delete('/opname/{opname}', [StockController::class, 'destroyOpname'])->name('opname.destroy');

        Route::post('/opname/sync', [StockController::class, 'syncOpname'])->name('opname.sync');
        Route::post('/opname', [StockController::class, 'storeOpname'])->name('opname.store');
        Route::put('/opname/{opname}', [StockController::class, 'updateOpname'])->name('opname.update');
        Route::delete('/opname/{opname}', [StockController::class, 'destroyOpname'])->name('opname.destroy');
    });

    Route::post('/inventori/scan-foto', [ScanController::class, 'readPhoto'])->name('scan.photo');

    Route::get('/bastb/{bastb}', [BastbController::class, 'show'])->name('bastb.show');

    Route::prefix('inventori/kategori')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('laporan')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export-csv', [ReportController::class, 'exportCsv'])->name('export');
    });

    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/pengaturan/password', [SettingController::class, 'updatePassword'])->name('settings.password');
    Route::get('/pengaturan/password', fn () => redirect()->route('settings.index'));
    Route::get('/pengaturan/backup-json', [SettingController::class, 'backupJson'])->name('settings.backup');
});