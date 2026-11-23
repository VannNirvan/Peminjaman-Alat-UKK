<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\Pengembalian;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard operasional petugas sarpras.
     *
     * [INPUT]
     * Tidak menerima parameter eksternal.
     *
     * [PROSES]
     * 1. Menghitung jumlah pengajuan peminjaman yang berstatus 'Pending'.
     * 2. Menghitung jumlah alat yang saat ini sedang dipinjam ('Disetujui').
     * 3. Menghitung jumlah pengembalian yang diproses pada hari ini.
     * 4. Mengambil daftar pengajuan pending terbaru dengan Eager Loading with(['user', 'alat.kategori']).
     * 5. Mengambil daftar alat yang sedang berstatus dipinjam untuk pemantauan jatuh tempo.
     *
     * [OUTPUT]
     * View 'petugas.dashboard' membawa statistik dan daftar antrean operasional.
     */
    public function index(): View
    {
        $pendingCount = Peminjaman::where('status', 'Pending')->count();
        $sedangDipinjamCount = Peminjaman::where('status', 'Disetujui')->count();
        $terlambatCount = Peminjaman::where('status', 'Disetujui')
            ->whereDate('tgl_rencana_kembali', '<', today())
            ->count();
        $kembaliHariIniCount = Pengembalian::whereDate('tgl_kembali_aktual', today())->count();

        $antreanPending = Peminjaman::with(['user', 'alat.kategori'])
            ->where('status', 'Pending')
            ->orderBy('id_peminjaman', 'asc')
            ->take(6)
            ->get();

        $pinjamanAktif = Peminjaman::with(['user', 'alat.kategori'])
            ->where('status', 'Disetujui')
            ->orderBy('tgl_rencana_kembali', 'asc')
            ->take(6)
            ->get();

        return view('petugas.dashboard', compact(
            'pendingCount',
            'sedangDipinjamCount',
            'terlambatCount',
            'kembaliHariIniCount',
            'antreanPending',
            'pinjamanAktif'
        ));
    }
}

