<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Memantau daftar alat yang sedang berstatus dipinjam ('Disetujui') dan riwayat pengembalian.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Pencarian nama peminjam atau alat.
     *
     * [PROSES]
     * 1. Mengambil data peminjaman berstatus 'Disetujui' dengan Eager Loading with(['user', 'alat.kategori']).
     * 2. Menghitung estimasi keterlambatan hari untuk setiap pinjaman aktif.
     * 3. Menerapkan paginasi pada daftar peminjaman aktif yang menunggu pengembalian fisik.
     *
     * [OUTPUT]
     * View 'petugas.pengembalian.index' membawa data $pinjamanAktif dan $riwayatPengembalian.
     */
    public function index(Request $request): View
    {
        $activeFilter = $request->input('filter', '');

        $semuaAktifCount = Peminjaman::where('status', 'Disetujui')
            ->doesntHave('pengembalian')
            ->count();

        $terlambatCount = Peminjaman::where('status', 'Disetujui')
            ->doesntHave('pengembalian')
            ->whereDate('tgl_rencana_kembali', '<', today())
            ->count();

        $query = Peminjaman::with(['user', 'alat.kategori'])
            ->where('status', 'Disetujui')
            ->doesntHave('pengembalian');

        if ($activeFilter === 'terlambat') {
            $query->whereDate('tgl_rencana_kembali', '<', today());
        }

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

        $pinjamanAktif = $query->orderBy('tgl_rencana_kembali', 'asc')->paginate(10)->withQueryString();

        $riwayatPengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])
            ->orderBy('id_pengembalian', 'desc')
            ->take(5)
            ->get();

        return view('petugas.pengembalian.index', compact(
            'pinjamanAktif',
            'riwayatPengembalian',
            'activeFilter',
            'semuaAktifCount',
            'terlambatCount'
        ));
    }

    /**
     * Menampilkan formulir pemrosesan pengembalian fisik alat dengan estimasi denda otomatis.
     *
     * [INPUT]
     * int $id (Primary Key id_peminjaman)
     *
     * [PROSES]
     * 1. Ambil data peminjaman dengan relasi alat dan user.
     * 2. Hitung estimasi keterlambatan berdasarkan tanggal hari ini dan tgl_rencana_kembali.
     * 3. Panggil Database Function fn_hitung_denda() via DB::select() untuk mendapatkan preview denda resmi.
     *
     * [OUTPUT]
     * View 'petugas.pengembalian.proses' membawa $peminjaman, $estimasiTerlambat, dan $estimasiDenda.
     */
    public function proses(int $id): View
    {
        $peminjaman = Peminjaman::with(['user', 'alat.kategori'])->findOrFail($id);

        $tglHariIni = now()->format('Y-m-d');
        $tglRencana = Carbon::parse($peminjaman->tgl_rencana_kembali)->format('Y-m-d');

        // Panggil fungsi database fn_hitung_denda untuk estimasi denda
        $result = DB::select(
            "SELECT fn_hitung_denda(?, ?, ?, ?) AS total_denda",
            [
                $tglRencana,
                $tglHariIni,
                $peminjaman->alat->denda_per_hari,
                $peminjaman->jumlah_pinjam
            ]
        );

        $estimasiDenda = $result[0]->total_denda ?? 0;
        $diff = Carbon::parse($tglHariIni)->diffInDays(Carbon::parse($tglRencana), false);
        $estimasiTerlambat = ($diff < 0) ? abs($diff) : 0;

        return view('petugas.pengembalian.proses', compact(
            'peminjaman',
            'estimasiTerlambat',
            'estimasiDenda',
            'tglHariIni'
        ));
    }

    /**
     * Menyimpan hasil pengembalian fisik alat menggunakan Stored Procedure SQL dan Database Transaction.
     *
     * [INPUT]
     * Request $request:
     * - 'id_peminjaman' (int, required, exists:peminjaman)
     * - 'tgl_kembali_aktual' (date, required)
     * - 'kondisi_kembali' (enum: 'Baik', 'Rusak Ringan', 'Rusak Berat', required)
     * - 'catatan' (string, nullable)
     *
     * [PROSES]
     * 1. Validasi masukan data pengembalian fisik.
     * 2. Buka DB::beginTransaction() untuk menjamin keutuhan data.
     * 3. Eksekusi Stored Procedure sp_proses_pengembalian(?,?,?,?) via DB::statement().
     *    - Stored Procedure memanggil fungsi fn_hitung_denda().
     *    - Menginsert baris data ke tabel pengembalian.
     *    - Memicu Trigger SQL trg_after_insert_pengembalian yang otomatis mengubah status peminjaman
     *      menjadi 'Dikembalikan', menambahkan stok_tersedia pada tabel alat, dan mencatat log aktivitas.
     * 4. Lakukan DB::commit().
     * 5. Tangkap Exception dan lakukan DB::rollBack() jika terjadi kegagalan.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'petugas.pengembalian.index' dengan pesan notifikasi sukses.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_peminjaman' => ['required', 'exists:peminjaman,id_peminjaman'],
            'tgl_kembali_aktual' => ['required', 'date'],
            'kondisi_kembali' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'catatan' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('alat')->findOrFail($validated['id_peminjaman']);

            if ($peminjaman->status !== 'Disetujui') {
                DB::rollBack();
                return back()->with('error', 'Status peminjaman ini bukan Disetujui atau sudah dikembalikan.');
            }

            // Eksekusi Stored Procedure MySQL
            DB::statement('CALL sp_proses_pengembalian(?, ?, ?, ?)', [
                $validated['id_peminjaman'],
                $validated['tgl_kembali_aktual'],
                $validated['kondisi_kembali'],
                $validated['catatan'] ?? ''
            ]);

            DB::commit();

            return redirect()->route('petugas.pengembalian.index')->with(
                'success',
                "Pengembalian fisik alat berhasil diselesaikan! Stok alat telah dikembalikan dan status transaksi selesai."
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memproses pengembalian alat: ' . $e->getMessage());
        }
    }
}

