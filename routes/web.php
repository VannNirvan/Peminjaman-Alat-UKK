<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\PengembalianController as AdminPengembalianController;
use App\Http\Controllers\Admin\LogAktivitasController as AdminLogAktivitasController;

// Petugas Controllers
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\PersetujuanController as PetugasPersetujuanController;
use App\Http\Controllers\Petugas\PengembalianController as PetugasPengembalianController;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporanController;

// Peminjam Controllers
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlatController;
use App\Http\Controllers\Peminjam\PeminjamanController as PeminjamPeminjamanController;
use App\Http\Controllers\Peminjam\PengembalianController as PeminjamPengembalianController;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Peminjaman Alat (UKK)
|--------------------------------------------------------------------------
*/

// Halaman Utama Publik (Landing Page)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Suppress / Blank Favicon
Route::get('/favicon.ico', function () {
    return response('', 204);
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| 1. Rute Role: Admin (role = 'admin')
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD User
    Route::resource('users', AdminUserController::class);

    // CRUD Kategori
    Route::resource('kategori', AdminKategoriController::class);

    // CRUD Alat
    Route::resource('alat', AdminAlatController::class);

    // CRUD Data Peminjaman
    Route::resource('peminjaman', AdminPeminjamanController::class);

    // CRUD Pengembalian
    Route::resource('pengembalian', AdminPengembalianController::class);

    // Log Aktivitas (Audit Trail)
    Route::get('/logs', [AdminLogAktivitasController::class, 'index'])->name('logs.index');
});

/*
|--------------------------------------------------------------------------
| 2. Rute Role: Petugas (role = 'petugas')
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    // Dashboard Petugas
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');

    // Menyetujui Peminjaman
    Route::get('/persetujuan', [PetugasPersetujuanController::class, 'index'])->name('persetujuan.index');
    Route::post('/persetujuan/{id}/setujui', [PetugasPersetujuanController::class, 'setujui'])->name('persetujuan.setujui');
    Route::post('/persetujuan/{id}/tolak', [PetugasPersetujuanController::class, 'tolak'])->name('persetujuan.tolak');

    // Memantau & Memproses Pengembalian
    Route::get('/pengembalian', [PetugasPengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/{id}/proses', [PetugasPengembalianController::class, 'proses'])->name('pengembalian.proses');
    Route::post('/pengembalian', [PetugasPengembalianController::class, 'store'])->name('pengembalian.store');

    // Mencetak Laporan
    Route::get('/laporan', [PetugasLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [PetugasLaporanController::class, 'cetak'])->name('laporan.cetak');
});

/*
|--------------------------------------------------------------------------
| 3. Rute Role: Peminjam (role = 'peminjam')
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    // Dashboard Peminjam
    Route::get('/dashboard', [PeminjamDashboardController::class, 'index'])->name('dashboard');

    // Melihat Daftar Alat / Katalog
    Route::get('/alat', [PeminjamAlatController::class, 'index'])->name('alat.index');

    // Mengajukan Peminjaman & Riwayat Pengajuan
    Route::get('/pinjam', [PeminjamPeminjamanController::class, 'index'])->name('pinjam.index');
    Route::get('/pinjam/tambah', [PeminjamPeminjamanController::class, 'create'])->name('pinjam.create');
    Route::post('/pinjam', [PeminjamPeminjamanController::class, 'store'])->name('pinjam.store');

    // Mengembalikan Alat
    Route::get('/kembali', [PeminjamPengembalianController::class, 'index'])->name('kembali.index');
    Route::post('/kembali/{id}/konfirmasi', [PeminjamPengembalianController::class, 'konfirmasi'])->name('kembali.konfirmasi');
});
