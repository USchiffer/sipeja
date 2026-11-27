<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KabarDukaController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SIPEJA (Sistem Informasi Pengurusan Jenazah)
|--------------------------------------------------------------------------
*/

// Guest routes (Autentikasi)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Modul Manajemen Pengguna (HANYA Admin)
    Route::middleware('role:admin')->prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // 2. Modul Laporan Kabar Duka
    Route::prefix('laporan-kabar-duka')->name('laporan-kabar-duka.')->group(function () {
        // Create & Store (Admin & Ketua RW)
        Route::middleware('role:admin,ketua_rw')->group(function () {
            Route::get('/create', [KabarDukaController::class, 'create'])->name('create');
            Route::post('/', [KabarDukaController::class, 'store'])->name('store');
        });

        // Edit, Update, Destroy (Admin only)
        Route::middleware('role:admin')->group(function () {
            Route::get('/{laporan_kabar_duka}/edit', [KabarDukaController::class, 'edit'])->name('edit');
            Route::put('/{laporan_kabar_duka}', [KabarDukaController::class, 'update'])->name('update');
            Route::delete('/{laporan_kabar_duka}', [KabarDukaController::class, 'destroy'])->name('destroy');
        });

        // View index & show detail (Admin, Bendahara, Petugas, Ketua RW)
        Route::middleware('role:admin,bendahara,petugas,ketua_rw')->group(function () {
            Route::get('/', [KabarDukaController::class, 'index'])->name('index');
            Route::get('/{laporan_kabar_duka}', [KabarDukaController::class, 'show'])->name('show');
        });
    });

    // 3. Modul Penugasan Tim
    Route::prefix('penugasan')->name('penugasan.')->group(function () {
        // Admin only create, store, destroy
        Route::middleware('role:admin')->group(function () {
            Route::get('/create', [PenugasanController::class, 'create'])->name('create');
            Route::post('/', [PenugasanController::class, 'store'])->name('store');
            Route::delete('/{penugasan}', [PenugasanController::class, 'destroy'])->name('destroy');
        });

        // Admin & Petugas (Index, Show detail, Update Status)
        Route::middleware('role:admin,petugas')->group(function () {
            Route::get('/', [PenugasanController::class, 'index'])->name('index');
            Route::get('/{penugasan}', [PenugasanController::class, 'show'])->name('show');
            Route::post('/{penugasan}/status', [PenugasanController::class, 'updateStatus'])->name('status');
        });
    });

    // 4. Modul Aset & Perlengkapan (HANYA Admin)
    Route::middleware('role:admin')->prefix('aset-dan-perlengkapan')->group(function () {
        Route::get('/', [AsetController::class, 'index'])->name('aset-dan-perlengkapan');

        // Aset Tetap (Ambulans, Keranda, Dipan pemandian, Tenda, Kursi)
        Route::name('aset.')->group(function () {
            Route::get('/aset/create', [AsetController::class, 'createAset'])->name('create');
            Route::post('/aset', [AsetController::class, 'storeAset'])->name('store');
            Route::get('/aset/{aset}/edit', [AsetController::class, 'editAset'])->name('edit');
            Route::put('/aset/{aset}', [AsetController::class, 'updateAset'])->name('update');
            Route::delete('/aset/{aset}', [AsetController::class, 'destroyAset'])->name('destroy');
        });

        // Perlengkapan Habis Pakai (Kain kafan, Kapas, Kapur barus, Pewangi)
        Route::name('perlengkapan.')->group(function () {
            Route::get('/perlengkapan/create', [AsetController::class, 'createPerlengkapan'])->name('create');
            Route::post('/perlengkapan', [AsetController::class, 'storePerlengkapan'])->name('store');
            Route::get('/perlengkapan/{aset}/edit', [AsetController::class, 'editPerlengkapan'])->name('edit');
            Route::put('/perlengkapan/{aset}', [AsetController::class, 'updatePerlengkapan'])->name('update');
            Route::delete('/perlengkapan/{aset}', [AsetController::class, 'destroyPerlengkapan'])->name('destroy');
        });

        // Transaksi Stok & Riwayat
        Route::name('stok.')->group(function () {
            Route::post('/{aset}/transaksi', [AsetController::class, 'storeTransaksiStok'])->name('transaksi');
            Route::get('/riwayat-transaksi', [AsetController::class, 'riwayatStok'])->name('riwayat');
        });
    });

    // 5. Modul Keuangan & Iuran Warga
    Route::prefix('keuangan')->group(function () {
        // Hak akses Read: Admin, Bendahara, dan Ketua RW
        Route::middleware('role:admin,bendahara,ketua_rw')->group(function () {
            Route::get('/', [KeuanganController::class, 'index'])->name('keuangan');
        });

        // Hak akses Kelola Data (CRUD): HANYA Admin dan Bendahara
        Route::middleware('role:admin,bendahara')->group(function () {
            // CRUD Transaksi Kas (Pemasukan / Pengeluaran)
            Route::name('keuangan.transaksi.')->prefix('transaksi')->group(function () {
                Route::get('/create', [KeuanganController::class, 'createTransaksi'])->name('create');
                Route::post('/', [KeuanganController::class, 'storeTransaksi'])->name('store');
                Route::get('/{transaksi}/edit', [KeuanganController::class, 'editTransaksi'])->name('edit');
                Route::put('/{transaksi}', [KeuanganController::class, 'updateTransaksi'])->name('update');
                Route::delete('/{transaksi}', [KeuanganController::class, 'destroyTransaksi'])->name('destroy');
            });

            // CRUD Kepala Keluarga
            Route::name('keuangan.kk.')->prefix('kepala-keluarga')->group(function () {
                Route::get('/create', [KeuanganController::class, 'createKK'])->name('create');
                Route::post('/', [KeuanganController::class, 'storeKK'])->name('store');
                Route::get('/{kk}/edit', [KeuanganController::class, 'editKK'])->name('edit');
                Route::put('/{kk}', [KeuanganController::class, 'updateKK'])->name('update');
                Route::delete('/{kk}', [KeuanganController::class, 'destroyKK'])->name('destroy');
            });

            // Iuran Warga
            Route::name('keuangan.iuran.')->prefix('iuran')->group(function () {
                Route::get('/create', [KeuanganController::class, 'createIuran'])->name('create');
                Route::post('/', [KeuanganController::class, 'storeIuran'])->name('store');
                Route::get('/{iuran}/edit', [KeuanganController::class, 'editIuran'])->name('edit');
                Route::put('/{iuran}', [KeuanganController::class, 'updateIuran'])->name('update');
                Route::delete('/{iuran}', [KeuanganController::class, 'destroyIuran'])->name('destroy');
            });
        });
    });

    // 6. Modul Laporan & Rekapitulasi (Admin, Bendahara, Petugas, Ketua RW)
    Route::middleware('role:admin,bendahara,petugas,ketua_rw')->prefix('laporan')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    });
});
