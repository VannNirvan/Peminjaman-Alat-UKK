<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PersetujuanController extends Controller
{
    /**
     * Menampilkan daftar pengajuan peminjaman alat yang berstatus 'Pending'.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Pencarian nama peminjam atau nama alat.
     *
     * [PROSES]
     * 1. Mengambil data peminjaman dengan status 'Pending'.
     * 2. Menerapkan Eager Loading with(['user', 'alat.kategori']) untuk mencegah query N+1.
     * 3. Menerapkan filter pencarian jika disediakan.
     * 4. Menerapkan pagination 10 item per halaman.
     *
     * [OUTPUT]
     * View 'petugas.persetujuan.index' membawa data $pengajuanPending.
     */
    public function index(Request $request): View
    {
        $query = Peminjaman::with(['user', 'alat.kategori'])
            ->where('status', 'Pending');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->whereHas('user', function ($u) use ($keyword) {
                    $u->where('nama_lengkap', 'like', "%{$keyword}%")
                      ->orWhere('username', 'like', "%{$keyword}%");
                })->orWhereHas('alat', function ($a) use ($keyword) {
                    $a->where('nama_alat', 'like', "%{$keyword}%")
                      ->orWhere('kode_alat', 'like', "%{$keyword}%");
                });
            });
        }

        $pengajuanPending = $query->orderBy('id_peminjaman', 'asc')->paginate(10)->withQueryString();

        return view('petugas.persetujuan.index', compact('pengajuanPending'));
    }

    /**
     * Menyetujui pengajuan peminjaman alat dengan transaksi basis data dan memicu Trigger database.
     *
     * [INPUT]
     * int $id (Primary Key id_peminjaman yang akan disetujui)
     *
     * [PROSES]
     * 1. Buka DB::beginTransaction().
     * 2. Kunci record alat dengan lockForUpdate() untuk mencegah race condition.
     * 3. Validasi bahwa stok alat mencukupi untuk jumlah yang dipinjam.
     * 4. Ubah status peminjaman menjadi 'Disetujui' dan isi id_petugas dengan user yang login.
     * 5. Eksekusi penyimpanan (secara otomatis memicu Trigger SQL trg_after_approve_peminjaman
     *    yang memotong stok_tersedia pada tabel alat dan mencatat log).
     * 6. Commit transaksi dengan DB::commit().
     * 7. Jika terjadi kegagalan atau stok kurang, batalkan dengan DB::rollBack().
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'petugas.persetujuan.index' disertai notifikasi hasil.
     */
    public function setujui(int $id): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('alat')->findOrFail($id);

            if ($peminjaman->status !== 'Pending') {
                DB::rollBack();
                return back()->with('error', 'Pengajuan ini sudah pernah diproses sebelumnya.');
            }

            // Kunci record alat dan periksa stok
            $alat = Alat::where('id_alat', $peminjaman->id_alat)->lockForUpdate()->firstOrFail();

            if ($alat->stok_tersedia < $peminjaman->jumlah_pinjam) {
                DB::rollBack();
                return back()->with('error', "Stok alat '{$alat->nama_alat}' tidak mencukupi (Tersedia: {$alat->stok_tersedia}, Diminta: {$peminjaman->jumlah_pinjam}).");
            }

            // Ubah status dan simpan (Trigger trg_after_approve_peminjaman akan memotong stok otomatis)
            $peminjaman->status = 'Disetujui';
            $peminjaman->id_petugas = Auth::id();
            $peminjaman->save();

            DB::commit();

            return redirect()->route('petugas.persetujuan.index')->with('success', "Peminjaman ID #{$id} berhasil disetujui! Stok alat telah otomatis diperbarui oleh sistem.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem saat menyetujui peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Menolak pengajuan peminjaman alat dengan transaksi basis data.
     *
     * [INPUT]
     * Request $request (Opsional: alasan penolakan pada 'alasan')
     * int $id (Primary Key id_peminjaman yang ditolak)
     *
     * [PROSES]
     * 1. Buka DB::beginTransaction().
     * 2. Periksa status peminjaman (wajib 'Pending').
     * 3. Ubah status menjadi 'Ditolak' dan catat id_petugas.
     * 4. Commit transaksi dan catat log aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'petugas.persetujuan.index'.
     */
    public function tolak(Request $request, int $id): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status !== 'Pending') {
                DB::rollBack();
                return back()->with('error', 'Pengajuan ini sudah pernah diproses sebelumnya.');
            }

            $alasan = $request->input('alasan');
            $peminjaman->status = 'Ditolak';
            $peminjaman->id_petugas = Auth::id();
            if ($alasan) {
                $peminjaman->keperluan = trim($peminjaman->keperluan . " [DITOLAK: {$alasan}]");
            }
            $peminjaman->save();

            DB::commit();

            LogService::log(
                'Tolak Peminjaman',
                "Petugas menolak peminjaman ID #{$id} dari user ID #{$peminjaman->id_user}." . ($alasan ? " Alasan: {$alasan}" : '')
            );

            return redirect()->route('petugas.persetujuan.index')->with('success', "Peminjaman ID #{$id} telah ditolak.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak peminjaman: ' . $e->getMessage());
        }
    }
}

