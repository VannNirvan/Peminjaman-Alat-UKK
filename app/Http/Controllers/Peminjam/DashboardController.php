<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard pribadi peminjam alat.
     *
     * [INPUT]
     * Tidak menerima parameter eksternal. User ID diambil dari sesi login Auth::id().
     *
     * [PROSES]
     * 1. Menghitung ringkasan statistik pinjaman milik user:
     *    - Total pinjaman aktif ('Disetujui').
     *    - Total pengajuan yang masih berstatus 'Pending'.
     *    - Total transaksi selesai ('Dikembalikan').
     *    - Total denda yang dikenakan kepada peminjam ini.
     * 2. Mengambil daftar pinjaman aktif peminjam dengan Eager Loading with(['alat.kategori', 'petugas']).
     * 3. Mengambil riwayat 5 transaksi peminjaman terakhir.
     *
     * [OUTPUT]
     * View 'peminjam.dashboard' membawa data metrik dan daftar transaksi.
     */
    public function index(): View
    {
        $userId = Auth::id();

        $pinjamanAktifCount = Peminjaman::where('id_user', $userId)->where('status', 'Disetujui')->count();
        $pendingCount = Peminjaman::where('id_user', $userId)->where('status', 'Pending')->count();
        $selesaiCount = Peminjaman::where('id_user', $userId)->where('status', 'Dikembalikan')->count();

        $totalDendaSaya = Peminjaman::where('id_user', $userId)
            ->whereHas('pengembalian')
            ->join('pengembalian', 'peminjaman.id_peminjaman', '=', 'pengembalian.id_peminjaman')
            ->sum('pengembalian.total_denda');

        $pinjamanAktif = Peminjaman::with(['alat.kategori', 'petugas'])
            ->where('id_user', $userId)
            ->where('status', 'Disetujui')
            ->orderBy('tgl_rencana_kembali', 'asc')
            ->get();

        $riwayatTerakhir = Peminjaman::with(['alat.kategori', 'pengembalian'])
            ->where('id_user', $userId)
            ->orderBy('id_peminjaman', 'desc')
            ->take(5)
            ->get();

        return view('peminjam.dashboard', compact(
            'pinjamanAktifCount',
            'pendingCount',
            'selesaiCount',
            'totalDendaSaya',
            'pinjamanAktif',
            'riwayatTerakhir'
        ));
    }
}

