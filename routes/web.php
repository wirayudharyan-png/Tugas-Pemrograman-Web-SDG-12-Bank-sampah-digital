<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RewardItemController;
use App\Http\Controllers\Admin\WasteCategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\RedemptionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Bank Sampah Digital
|--------------------------------------------------------------------------
| Lapisan akses:  guest  ->  auth  ->  role (EnsureRole)  ->  policy (di controller)
*/

// --- Tamu -------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
});

// --- Pengguna login -------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Petugas & Admin. PENTING: harus didaftarkan SEBELUM /setoran/{deposit}.
    Route::middleware(EnsureRole::class.':petugas,admin')->group(function () {
        Route::get('/setoran/buat', [DepositController::class, 'create'])->name('deposits.create');
        Route::post('/setoran', [DepositController::class, 'store'])->name('deposits.store');
        Route::patch('/penukaran/{redemption}/selesai', [RedemptionController::class, 'complete'])->name('redemptions.complete');

        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/buat', [UserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    });

    // Semua peran (data difilter / diotorisasi di controller & policy).
    Route::get('/setoran', [DepositController::class, 'index'])->name('deposits.index');
    Route::get('/setoran/{deposit}', [DepositController::class, 'show'])->name('deposits.show');
    Route::get('/setoran/{deposit}/struk', [DepositController::class, 'receipt'])->name('deposits.receipt');
    Route::get('/penukaran', [RedemptionController::class, 'index'])->name('redemptions.index');
    Route::patch('/penukaran/{redemption}/batal', [RedemptionController::class, 'cancel'])->name('redemptions.cancel');

    // Nasabah
    Route::middleware(EnsureRole::class.':nasabah')->group(function () {
        Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
        Route::post('/penukaran', [RedemptionController::class, 'store'])->name('redemptions.store');
    });

    // Admin
    Route::middleware(EnsureRole::class.':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', WasteCategoryController::class)->except('show');
        Route::resource('rewards', RewardItemController::class)->except('show');
        Route::get('laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');
        Route::patch('setoran/{deposit}/batalkan', [DepositController::class, 'void'])->name('deposits.void');
    });
});
