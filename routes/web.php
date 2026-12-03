<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Dosen;

// Controllers
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\RekognisiController as AdminRekognisiController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\RekognisiController as DosenRekognisiController;
use App\Http\Controllers\Dosen\VerifikasiController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\DokumenController;
use App\Http\Controllers\Mahasiswa\KonsultasiController;
use App\Http\Controllers\Mahasiswa\RekognisiController as MahasiswaRekognisiController;

// Landing Page
Route::get('/', fn () => view('landing'));

// Auth Routes
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::post('/logout', 'logout')->name('logout');
});

// Route Lupa Password (Halaman Login / Guest)
Route::controller(PasswordController::class)->group(function () {
    Route::get('/lupa-password', 'showForgotForm')->name('password.request');
    Route::post('/lupa-password', 'resetDirectPassword')->name('password.update.direct');
});

Route::middleware(['auth'])->group(function () {

    // Route Ganti Password (Mahasiswa & Dosen)
    Route::controller(PasswordController::class)->group(function () {
        Route::get('/ganti-password', 'showChangeForm')->name('password.change.form');
        Route::post('/ganti-password', 'updatePassword')->name('password.change.update');
    });

    // =========================================================================
    // ADMIN ROUTES
    // =========================================================================
    Route::prefix('admin')->name('admin.')->group(function () {

        // Pengaturan Sistem
        Route::prefix('pengaturan')->name('pengaturan.')->controller(PengaturanController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/periode-aktif', 'setPeriodeAktif')->name('periode.aktif');
            Route::post('/periode-store', 'storePeriode')->name('periode.store');
            Route::post('/periode-hapus/{id}', 'destroyPeriode')->name('periode.destroy');
            Route::post('/update', 'updatePengaturan')->name('update');
        });

        // Master Data Rekognisi
        Route::prefix('rekognisi')->name('rekognisi.')->controller(AdminRekognisiController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::post('/jadwal', 'updateJadwal')->name('jadwal');
            Route::delete('/{id}', 'destroy')->name('destroy');
            Route::get('/export-pdf', 'exportPdf')->name('export.pdf');
        });

        // Modul Admin Utama
        Route::controller(AdminController::class)->group(function () {
            // Dashboard & Export PDF
            Route::get('/dashboard', 'dashboard')->name('dashboard');
            Route::get('/pemetaan/pdf', 'exportPemetaanPdf')->name('pemetaan.pdf');
            Route::get('/dosen/export-akun-pdf', 'exportAkunDosenPdf')->name('dosen.export_pdf');
            Route::get('/mahasiswa/export-akun-pdf', 'exportAkunMahasiswaPdf')->name('mahasiswa.export_pdf');

            // Data Dosen
            Route::get('/dosen', 'indexDosen')->name('dosen.index');
            Route::get('/dosen/create', 'createDosen')->name('dosen.create');
            Route::post('/dosen/store', 'storeDosen')->name('dosen.store');
            Route::get('/dosen/{id}/edit', 'editDosen')->name('dosen.edit');
            Route::put('/dosen/{id}', 'updateDosen')->name('dosen.update');
            Route::delete('/dosen/{id}', 'destroyDosen')->name('dosen.destroy');

            // Data Mahasiswa
            Route::get('/mahasiswa', 'indexMahasiswa')->name('mahasiswa.index');
            Route::get('/mahasiswa/create', 'createMahasiswa')->name('mahasiswa.create');
            Route::post('/mahasiswa/store', 'storeMahasiswa')->name('mahasiswa.store');
            Route::get('/mahasiswa/{id}/edit', 'editMahasiswa')->name('mahasiswa.edit');
            Route::put('/mahasiswa/{id}', 'updateMahasiswa')->name('mahasiswa.update');
            Route::delete('/mahasiswa/{id}', 'destroyMahasiswa')->name('mahasiswa.destroy');

            // Data Sekolah
            Route::get('/sekolah', 'indexSekolah')->name('sekolah.index');
            Route::get('/sekolah/create', 'createSekolah')->name('sekolah.create');
            Route::post('/sekolah/store', 'storeSekolah')->name('sekolah.store');
            Route::get('/sekolah/{id}/edit', 'editSekolah')->name('sekolah.edit');
            Route::put('/sekolah/{id}', 'updateSekolah')->name('sekolah.update');
            Route::delete('/sekolah/{id}', 'destroySekolah')->name('sekolah.destroy');

            // Pemetaan Bimbingan
            Route::get('/pemetaan', 'indexPemetaan')->name('pemetaan.index');
            Route::get('/pemetaan/create', 'createPemetaan')->name('pemetaan.create');
            Route::post('/pemetaan/store', 'storePemetaan')->name('pemetaan.store');
            Route::get('/pemetaan/{id}/edit', 'editPemetaan')->name('pemetaan.edit');
            Route::put('/pemetaan/{id}', 'updatePemetaan')->name('pemetaan.update');
            Route::delete('/pemetaan/{id}', 'destroyPemetaan')->name('pemetaan.destroy');
        });
    });

    // =========================================================================
    // MAHASISWA ROUTES
    // =========================================================================
    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');

        // Data Guru Pamong
        Route::get('/guru-pamong', [MahasiswaDashboardController::class, 'formGuruPamong'])->name('pamong.form');
        Route::post('/guru-pamong', [MahasiswaDashboardController::class, 'simpanGuruPamong'])->name('pamong.simpan');

        // Kartu Konsultasi & Cetak PDF
        Route::get('/kartu-konsultasi', [MahasiswaDashboardController::class, 'halamanKartu'])->name('kartu');
        Route::get('/kartu-konsultasi/cetak', [MahasiswaDashboardController::class, 'cetakKartu'])->name('kartu.cetak');

        // Konsultasi / Log Bimbingan
        Route::controller(KonsultasiController::class)->prefix('konsultasi')->name('konsultasi.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/tambah', 'create')->name('create');
            Route::post('/', 'store')->name('store');
        });

        // Mata Kuliah Rekognisi & Cetak PDF
        Route::controller(MahasiswaRekognisiController::class)->prefix('rekognisi')->name('rekognisi.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/tambah', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/cetak-pdf', 'cetakPdf')->name('cetak');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // Upload Dokumen
        Route::controller(DokumenController::class)->prefix('dokumen')->name('dokumen.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
        });
    });

    // =========================================================================
    // DOSEN ROUTES
    // =========================================================================
    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');

        // Verifikasi Konsultasi
        Route::controller(VerifikasiController::class)->prefix('konsultasi')->name('konsultasi.')->group(function () {
            Route::get('/{id}/verify', 'verify')->name('verify');
            Route::post('/{konsultasi}/setujui', 'setujui')->name('setujui');
            Route::post('/{konsultasi}/tolak', 'tolak')->name('tolak');
        });

        // Mahasiswa Bimbingan
        Route::get('/mahasiswa-bimbingan', [DosenDashboardController::class, 'mahasiswaBimbingan'])->name('mahasiswa.bimbingan');
        Route::get('/mahasiswa-bimbingan/{id}', [DosenDashboardController::class, 'detailMahasiswa'])->name('mahasiswa.detail');
        Route::get('/mahasiswa-bimbingan/{id}/cetak', [DosenDashboardController::class, 'cetakKartu'])->name('mahasiswa.cetak');

        // Monitoring & Verifikasi Rekognisi Mahasiswa
        Route::controller(DosenRekognisiController::class)->prefix('rekognisi')->name('rekognisi.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/update/{id}', 'update')->name('update');
            Route::get('/{mahasiswa_id}', 'show')->name('show');
            Route::put('/{mahasiswa_id}/update-batas', 'updateBatasSks')->name('updateBatas');
        });
    });
});

// Preview Routes (Development)
Route::get('/preview-dashboard', function () {
    Auth::loginUsingId(1);
    return redirect()->route('mahasiswa.dashboard');
});

Route::get('/preview-dashboard-dosen', function () {
    $dosen = Dosen::first();
    if ($dosen) {
        Auth::loginUsingId($dosen->user_id);
    }
    return redirect()->route('dosen.dashboard');
});