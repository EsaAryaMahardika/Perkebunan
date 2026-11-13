<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Master\DriverController;
use App\Http\Controllers\Master\EmployeeController;
use App\Http\Controllers\Master\FinancialCategoryController;
use App\Http\Controllers\Master\ItemController;
use App\Http\Controllers\Master\LandController;
use App\Http\Controllers\Master\PlantingCycleController;
use App\Http\Controllers\Master\VehicleController;
use App\Http\Controllers\Master\VendorController;
use App\Http\Controllers\Master\WarehouseController;
use App\Http\Controllers\Master\WorkActivityController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TrxController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'login')->name('login_view');
    Route::post('/login', [UserController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/', [HomeController::class, 'home'])->name('home');
    Route::get('/transaksi', [TrxController::class, 'index'])->name('trx_view');
    Route::get('/project', [ProjectController::class, 'index'])->name('project_view');
    Route::get('/kategori', [CategoryController::class, 'index'])->name('category_view');
    Route::get('/stock', [StockController::class, 'index'])->name('stock_view');
    Route::get('/data-hutang', [DebtController::class, 'index'])->name('debt_view');
    Route::get('/data-penjualan', [SalesController::class, 'index'])->name('sales_view');
    Route::get('/kontraktor', [ContractorController::class, 'index'])->name('contractor_view');

    Route::prefix('laporan')->group(function () {
        Route::get('/pengeluaran', [ReportController::class, 'pengeluaran'])->name('pengeluaran_view');
        Route::get('/pengeluaran/cetak', [ReportController::class, 'pengeluaranCetak'])->name('pengeluaran_cetak');
        Route::get('/pemasukan', [ReportController::class, 'pemasukan'])->name('pemasukan_view');
        Route::get('/pemasukan/cetak', [ReportController::class, 'pemasukanCetak'])->name('pemasukan_cetak');
        Route::get('/pengeluaran-dan-pemasukan', [ReportController::class, 'both'])->name('both_view');
        Route::get('/pengeluaran-dan-pemasukan/cetak', [ReportController::class, 'bothCetak'])->name('both_cetak');
        Route::get('/riwayat-keungan', [ReportController::class, 'history'])->name('history_view');
    });

    Route::prefix('master')->name('master.')->group(function () {
        $resources = [
            'lands' => LandController::class,
            'planting-cycles' => PlantingCycleController::class,
            'employees' => EmployeeController::class,
            'vendors' => VendorController::class,
            'warehouses' => WarehouseController::class,
            'items' => ItemController::class,
            'vehicles' => VehicleController::class,
            'drivers' => DriverController::class,
            'work-activities' => WorkActivityController::class,
            'financial-categories' => FinancialCategoryController::class,
        ];

        foreach ($resources as $uri => $controller) {
            Route::post("$uri/{id}/restore", [$controller, 'restore'])
                ->name("$uri.restore");
            Route::delete("$uri/{id}/force-delete", [$controller, 'forceDelete'])
                ->name("$uri.force-delete");
            Route::resource($uri, $controller)->except(['destroy'])->names($uri);
            Route::delete("$uri/{id}", [$controller, 'destroy'])->name("$uri.destroy");
        }
    });
});
