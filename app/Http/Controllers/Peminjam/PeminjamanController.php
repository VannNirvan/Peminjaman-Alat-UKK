<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan riwayat transaksi peminjaman milik peminjam yang sedang login.
     *
     * [INPUT]
     * Request $request:
     * - 'status' (string, opsional): Filter status peminjaman.
     *
     * [PROSES]
     * 1. Query tabel peminjaman dibatasi hanya milik Auth::id().
     * 2. Eager Loading relasi alat.kategori, petugas, dan pengembalian.
     * 3. Paginasi 10 data per halaman.
     *
     * [OUTPUT]
     * View 'peminjam.pinjam.index' membawa koleksi $riwayatPinjam.
     */
    public function index(Request $request): View
    {
        $query = Peminjaman::with(['alat.kategori', 'petugas', 'pengembalian'])
            ->where('id_user', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $riwayatPinjam = $query->orderBy('id_peminjaman', 'desc')->paginate(10)->withQueryString();

        return view('peminjam.pinjam.index', compact('riwayatPinjam'));
    }

    /**
     * Menampilkan formulir pengajuan peminjaman alat.
     *
     * [INPUT]
     * Request $request:
     * - 'id_alat' (int, opsional): ID alat yang dipilih dari katalog.
     *
     * [PROSES]
     * 1. Mengambil daftar seluruh alat yang memiliki stok_tersedia > 0.
     * 2. Jika parameter id_alat diberikan, ambil data alat terpilih untuk auto-select form.
     *
     * [OUTPUT]
     * View 'peminjam.pinjam.create' membawa $alatList dan $alatTerpilih.
     */
    public function create(Request $request): View
    {
        $alatList = Alat::where('stok_tersedia', '>', 0)->orderBy('nama_alat')->get();
        $alatTerpilih = null;

        if ($request->filled('id_alat')) {
            $alatTerpilih = Alat::find($request->input('id_alat'));
        }

        return view('peminjam.pinjam.create', compact('alatList', 'alatTerpilih'));
    }

    /**
     * Menyimpan pengajuan peminjaman baru ke database dengan status awal 'Pending'.
     *
     * [INPUT]
     * Request $request:
     * - 'id_alat' (int, required, exists:alat)
     * - 'jumlah_pinjam' (int, required, min 1)
     * - 'tgl_pinjam' (date, required)
     * - 'tgl_rencana_kembali' (date, required, after_or_equal:tgl_pinjam)
     * - 'keperluan' (string, nullable)
     *
     * [PROSES]
     * 1. Validasi input request.
     * 2. Buka DB::beginTransaction().
     * 3. Ambil data alat dengan kunci baris (lockForUpdate).
     * 4. Pastikan stok_tersedia >= jumlah_pinjam. Jika tidak cukup, tolak dan rollback.
     * 5. Buat record peminjaman dengan status awal 'Pending' dan id_petugas null.
     * 6. Commit transaksi DB::commit().
     * 7. Catat aktivitas pengajuan pinjaman ke tabel log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'peminjam.pinjam.index' dengan pesan sukses.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_alat' => ['required', 'exists:alat,id_alat'],
            'jumlah_pinjam' => ['required', 'integer', 'min:1'],
            'tgl_pinjam' => ['required', 'date'],
            'tgl_rencana_kembali' => ['required', 'date', 'after_or_equal:tgl_pinjam'],
            'keperluan' => ['nullable', 'string', 'max:500'],
        ], [
            'id_alat.required' => 'Silakan pilih alat yang ingin dipinjam.',
            'tgl_rencana_kembali.after_or_equal' => 'Tanggal rencana kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        DB::beginTransaction();
        try {
            $alat = Alat::where('id_alat', $validated['id_alat'])->lockForUpdate()->firstOrFail();

            if ($alat->stok_tersedia < $validated['jumlah_pinjam']) {
                DB::rollBack();
                return back()->withInput()->with('error', "Maaf, stok alat '{$alat->nama_alat}' saat ini tidak mencukupi (Tersedia: {$alat->stok_tersedia}).");
            }

            $user = Auth::user();

            $peminjaman = Peminjaman::create([
                'id_user' => $user->id_user,
                'id_petugas' => null,
                'id_alat' => $alat->id_alat,
                'jumlah_pinjam' => $validated['jumlah_pinjam'],
                'tgl_pinjam' => $validated['tgl_pinjam'],
                'tgl_rencana_kembali' => $validated['tgl_rencana_kembali'],
                'status' => 'Pending',
                'keperluan' => $validated['keperluan'] ?? null,
            ]);

            DB::commit();

            LogService::log(
                'Pengajuan Peminjaman',
                "Peminjam {$user->nama_lengkap} mengajukan pinjaman alat '{$alat->nama_alat}' sebanyak {$validated['jumlah_pinjam']} unit (ID #{$peminjaman->id_peminjaman}).",
                $user->id_user
            );

            return redirect()->route('peminjam.pinjam.index')->with(
                'success',
                "Pengajuan peminjaman alat '{$alat->nama_alat}' berhasil dikirim! Mohon menunggu verifikasi dari Petugas Sarpras."
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat mengajukan peminjaman: ' . $e->getMessage());
        }
    }
}

