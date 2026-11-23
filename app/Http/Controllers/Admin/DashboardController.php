<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama administrator.
     *
     * [INPUT]
     * Tidak menerima input parameter eksternal.
     *
     * [PROSES]
     * 1. Menghitung total data user terdaftar menggunakan agregasi SQL COUNT().
     * 2. Menghitung total item alat dan ketersediaan stok alat.
     * 3. Menghitung jumlah peminjaman aktif yang berstatus 'Disetujui'.
     * 4. Menghitung total akumulasi denda yang terkumpul menggunakan SUM(total_denda).
     * 5. Mengambil 10 data log aktivitas terbaru dengan Eager Loading relasi 'user'.
     * 6. Mengambil 5 transaksi peminjaman terbaru dengan Eager Loading.
     *
     * [OUTPUT]
     * View 'admin.dashboard' beserta variabel data statistik dan daftar aktivitas terbaru.
     */
    public function index(): View
    {
        $totalUser = User::count();
        $totalAlat = Alat::count();
        $stokTotalUnit = (int) Alat::sum('stok_total');
        $stokTersediaUnit = (int) Alat::sum('stok_tersedia');
        $alatPerluPerhatian = Alat::where('kondisi', '!=', 'Baik')->count();

        $peminjamanAktif = Peminjaman::where('status', 'Disetujui')->count();
        $peminjamanPending = Peminjaman::where('status', 'Pending')->count();
        $peminjamanTerlambat = Peminjaman::where('status', 'Disetujui')
            ->whereDate('tgl_rencana_kembali', '<', today())
            ->count();
        $totalDenda = Pengembalian::sum('total_denda');

        $recentLogs = LogAktivitas::with('user')
            ->orderBy('id_log', 'desc')
            ->take(7)
            ->get();

        $recentPeminjaman = Peminjaman::with(['user', 'alat.kategori'])
            ->orderBy('id_peminjaman', 'desc')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalAlat',
            'stokTotalUnit',
            'stokTersediaUnit',
            'alatPerluPerhatian',
            'peminjamanAktif',
            'peminjamanPending',
            'peminjamanTerlambat',
            'totalDenda',
            'recentLogs',
            'recentPeminjaman'
        ));
    }
}

