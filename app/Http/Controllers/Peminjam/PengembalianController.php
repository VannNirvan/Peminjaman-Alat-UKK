<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Menampilkan daftar pinjaman aktif milik pengguna yang perlu dikembalikan,
     * lengkap dengan tanggal jatuh tempo dan estimasi denda otomatis.
     *
     * [INPUT]
     * Tidak menerima parameter input eksternal. User ID diambil dari sesi Auth::id().
     *
     * [PROSES]
     * 1. Mengambil data peminjaman milik user dengan status 'Disetujui'.
     * 2. Eager Loading relasi alat.kategori dan petugas.
     * 3. Untuk setiap pinjaman aktif, hitung selisih hari keterlambatan dan panggil
     *    fungsi database SQL fn_hitung_denda() untuk memperoleh estimasi denda keterlambatan resmi.
     *
     * [OUTPUT]
     * View 'peminjam.kembali.index' membawa koleksi $pinjamanAktif beserta atribut dinamis keterlambatan dan denda.
     */
    public function index(): View
    {
        $userId = Auth::id();
        $tglHariIni = now()->format('Y-m-d');

        $pinjamanAktif = Peminjaman::with(['alat.kategori', 'petugas'])
            ->where('id_user', $userId)
            ->where('status', 'Disetujui')
            ->orderBy('tgl_rencana_kembali', 'asc')
            ->get();

        foreach ($pinjamanAktif as $p) {
            $tglRencana = Carbon::parse($p->tgl_rencana_kembali)->format('Y-m-d');
            $diff = Carbon::parse($tglHariIni)->diffInDays(Carbon::parse($tglRencana), false);
            
            $p->terlambat_hari = ($diff < 0) ? abs($diff) : 0;

            // Panggil Database Function fn_hitung_denda
            $calc = DB::select(
                "SELECT fn_hitung_denda(?, ?, ?, ?) AS total_denda",
                [
                    $tglRencana,
                    $tglHariIni,
                    $p->alat->denda_per_hari,
                    $p->jumlah_pinjam
                ]
            );

            $p->estimasi_denda = $calc[0]->total_denda ?? 0;
        }

        return view('peminjam.kembali.index', compact('pinjamanAktif'));
    }

    /**
     * Mengajukan konfirmasi kesiapan pengembalian fisik alat ke ruang sarpras.
     *
     * [INPUT]
     * Request $request (Catatan konfirmasi)
     * int $id (Primary Key id_peminjaman)
     *
     * [PROSES]
     * 1. Validasi kepemilikan transaksi peminjaman.
     * 2. Catat notifikasi aktivitas ke tabel log_aktivitas bahwa peminjam siap menyerahkan fisik barang.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'peminjam.kembali.index' dengan instruksi tindak lanjut.
     */
    public function konfirmasi(Request $request, int $id): RedirectResponse
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('id_user', Auth::id())
            ->where('id_peminjaman', $id)
            ->where('status', 'Disetujui')
            ->firstOrFail();

        $catatan = $request->input('catatan');

        LogService::log(
            'Konfirmasi Pengembalian Peminjam',
            "Peminjam " . Auth::user()->nama_lengkap . " mengonfirmasi pengembalian untuk pinjaman ID #{$id} ({$peminjaman->alat->nama_alat})." . ($catatan ? " Catatan: {$catatan}" : ''),
            Auth::id()
        );

        return redirect()->route('peminjam.kembali.index')->with(
            'success',
            "Konfirmasi pengembalian alat '{$peminjaman->alat->nama_alat}' telah dicatat! Silakan temui Petugas Sarpras untuk verifikasi kondisi fisik alat dan penyelesaian administrasi."
        );
    }
}

