<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman filter dan pratinjau laporan transaksi peminjaman & pengembalian.
     *
     * [INPUT]
     * Request $request:
     * - 'tgl_mulai' (date, opsional): Tanggal awal filter peminjaman.
     * - 'tgl_selesai' (date, opsional): Tanggal akhir filter peminjaman.
     * - 'status' (string, opsional): Filter status ('Pending', 'Disetujui', 'Ditolak', 'Dikembalikan').
     *
     * [PROSES]
     * 1. Mengambil data transaksi dengan Eager Loading with(['user', 'petugas', 'alat.kategori', 'pengembalian']).
     * 2. Menerapkan filter rentang tanggal dan status transaksi jika disediakan.
     * 3. Menghitung total transaksi, total denda terakumulasi, dan jumlah alat dipinjam.
     * 4. Menerapkan paginasi untuk tampilan pratinjau di layar.
     *
     * [OUTPUT]
     * View 'petugas.laporan.index' membawa data $laporan dan statistik ringkasan.
     */
    public function index(Request $request): View
    {
        $query = Peminjaman::with(['user', 'petugas', 'alat.kategori', 'pengembalian']);

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('tgl_pinjam', '>=', $request->input('tgl_mulai'));
        }

        if ($request->filled('tgl_selesai')) {
            $query->whereDate('tgl_pinjam', '<=', $request->input('tgl_selesai'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $totalData = (clone $query)->count();
        $totalAlatDipinjam = (clone $query)->whereIn('status', ['Disetujui', 'Dikembalikan'])->sum('jumlah_pinjam');
        
        $totalDenda = (clone $query)->whereHas('pengembalian')
            ->join('pengembalian', 'peminjaman.id_peminjaman', '=', 'pengembalian.id_peminjaman')
            ->sum('pengembalian.total_denda');

        $laporan = $query->orderBy('id_peminjaman', 'desc')->paginate(15)->withQueryString();

        return view('petugas.laporan.index', compact(
            'laporan',
            'totalData',
            'totalAlatDipinjam',
            'totalDenda'
        ));
    }

    /**
     * Menampilkan layout cetak laporan resmi yang siap diprint atau diekspor ke PDF via browser.
     *
     * [INPUT]
     * Request $request (Parameter filter: tgl_mulai, tgl_selesai, status)
     *
     * [PROSES]
     * 1. Mengambil seluruh data transaksi yang sesuai filter tanpa paginasi (all records for printing).
     * 2. Menghitung ringkasan statistik (total denda, total barang dipinjam).
     * 3. Menyediakan format tanggal periode laporan dan nama petugas yang mencetak.
     *
     * [OUTPUT]
     * View 'petugas.laporan.cetak' dengan styling kop surat resmi dan blok tanda tangan.
     */
    public function cetak(Request $request): View
    {
        $query = Peminjaman::with(['user', 'petugas', 'alat.kategori', 'pengembalian']);

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('tgl_pinjam', '>=', $request->input('tgl_mulai'));
        }

        if ($request->filled('tgl_selesai')) {
            $query->whereDate('tgl_pinjam', '<=', $request->input('tgl_selesai'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $transaksi = $query->orderBy('tgl_pinjam', 'desc')->get();

        $totalDenda = 0;
        foreach ($transaksi as $item) {
            if ($item->pengembalian) {
                $totalDenda += $item->pengembalian->total_denda;
            }
        }

        return view('petugas.laporan.cetak', compact('transaksi', 'totalDenda'));
    }
}

