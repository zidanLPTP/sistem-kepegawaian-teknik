<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JabfungController;
use App\Http\Controllers\PangkatController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PersetujuanController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', function () {
    $totalPengguna = \App\Models\Pengguna::count();
    $totalSuratTugas = \App\Models\PengajuanSuratTugas::count();
    $totalPangkat = \App\Models\PengajuanPangkatGolongan::count();
    $totalJabfung = \App\Models\PengajuanJabatanFungsional::count();

    return view('welcome', compact('totalPengguna', 'totalSuratTugas', 'totalPangkat', 'totalJabfung'));
});

// Halaman Login
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

// Halaman yang butuh Login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/switch-role/{id_peran}', [AuthController::class, 'switchRole'])->name('switch.role');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- Rute Global  ---
    Route::get('/profil', [\App\Http\Controllers\ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [\App\Http\Controllers\ProfilController::class, 'edit'])->name('profil.edit');
    Route::post('/profil', [\App\Http\Controllers\ProfilController::class, 'update'])->name('profil.update');

    // --- Rute Khusus DOSEN dan PIMPINAN ---
    Route::middleware('role:Dosen')->group(function () {
        // Surat Tugas
        Route::get('/surat-tugas', [SuratTugasController::class, 'index'])->name('surat-tugas.index');
        Route::get('/surat-tugas/buat', [SuratTugasController::class, 'create'])->name('surat-tugas.create');
        Route::post('/surat-tugas', [SuratTugasController::class, 'store'])->name('surat-tugas.store');
        Route::get('/surat-tugas/{id}/edit', [SuratTugasController::class, 'edit'])->name('surat-tugas.edit');
        Route::put('/surat-tugas/{id}', [SuratTugasController::class, 'update'])->name('surat-tugas.update');
        Route::delete('/surat-tugas/{id}', [SuratTugasController::class, 'destroy'])->name('surat-tugas.destroy');
        Route::post('/surat-tugas/{id}/ajukan', [SuratTugasController::class, 'ajukan'])->name('surat-tugas.ajukan');

        // Kepangkatan
        Route::get('/kepangkatan', [PangkatController::class, 'index'])->name('kepangkatan.index');
        Route::get('/kepangkatan/buat', [PangkatController::class, 'create'])->name('kepangkatan.create');
        Route::post('/kepangkatan', [PangkatController::class, 'store'])->name('kepangkatan.store');
        Route::get('/kepangkatan/{id}/edit', [PangkatController::class, 'edit'])->name('kepangkatan.edit');
        Route::put('/kepangkatan/{id}', [PangkatController::class, 'update'])->name('kepangkatan.update');
        Route::delete('/kepangkatan/{id}', [PangkatController::class, 'destroy'])->name('kepangkatan.destroy');
        Route::post('/kepangkatan/{id}/ajukan', [PangkatController::class, 'ajukan'])->name('kepangkatan.ajukan');

        // Jabatan Fungsional
        Route::get('/jabfung', [JabfungController::class, 'index'])->name('jabfung.index');
        Route::get('/jabfung/buat', [JabfungController::class, 'create'])->name('jabfung.create');
        Route::post('/jabfung', [JabfungController::class, 'store'])->name('jabfung.store');
        Route::get('/jabfung/{id}/edit', [JabfungController::class, 'edit'])->name('jabfung.edit');
        Route::put('/jabfung/{id}', [JabfungController::class, 'update'])->name('jabfung.update');
        Route::delete('/jabfung/{id}', [JabfungController::class, 'destroy'])->name('jabfung.destroy');
        Route::post('/jabfung/{id}/ajukan', [JabfungController::class, 'ajukan'])->name('jabfung.ajukan');
    });

    // --- Rute Khusus OPERATOR ---
    Route::middleware('role:Operator')->group(function () {
        Route::get('/verifikasi-berkas', [VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::post('/verifikasi-berkas/{jenis}/{id}', [VerifikasiController::class, 'proses'])->name('verifikasi.proses');
        Route::resource('biodata', \App\Http\Controllers\BiodataController::class);
        Route::get('/direktori-pegawai', [\App\Http\Controllers\ProfilController::class, 'direktori'])->name('profil.direktori');
    });

    // --- Rute Khusus ADMIN ---
    Route::middleware('role:Admin')->group(function () {
        Route::resource('pengguna', PenggunaController::class);
        Route::get('/log-aktivitas', [\App\Http\Controllers\LogAktivitasController::class, 'index'])->name('log.index');
    });

    // --- Rute Khusus PIMPINAN ---
    Route::middleware('role:Pimpinan')->group(function () {
        Route::get('/persetujuan-pimpinan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
        Route::post('/persetujuan-pimpinan/{jenis}/{id}', [PersetujuanController::class, 'proses'])->name('persetujuan.proses');
    });
});
