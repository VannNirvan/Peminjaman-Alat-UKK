<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PengembalianController extends Controller
{
    /**
     * Menampilkan seluruh riwayat pengembalian alat beserta detail denda.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Pencarian nama peminjam atau nama alat.
     * - 'kondisi' (string, opsional): Filter kondisi kembali.
     *
     * [PROSES]
     * 1. Mengambil data pengembalian dengan Eager Loading with(['peminjaman.user', 'peminjaman.alat.kategori']).
     * 2. Menerapkan filter kondisi dan kata kunci pencarian.
     * 3. Paginate(10) untuk efisiensi render.
     *
     * [OUTPUT]
     * View 'admin.pengembalian.index' membawa data $pengembalian.
     */
    public function index(Request $request): View
    {
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat.kategori']);

        if ($request->filled('kondisi')) {
            $query->where('kondisi_kembali', $request->input('kondisi'));
        }

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->whereHas('peminjaman', function ($p) use ($keyword) {
                $p->whereHas('user', function ($u) use ($keyword) {
                    $u->where('nama_lengkap', 'like', "%{$keyword}%")
                      ->orWhere('username', 'like', "%{$keyword}%");
                })->orWhereHas('alat', function ($a) use ($keyword) {
                    $a->where('nama_alat', 'like', "%{$keyword}%")
                      ->orWhere('kode_alat', 'like', "%{$keyword}%");
                });
            });
        }

        $pengembalian = $query->orderBy('id_pengembalian', 'desc')->paginate(10)->withQueryString();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    /**
     * Menampilkan formulir pencatatan pengembalian baru.
     *
     * [INPUT]
     * Tidak menerima input eksternal.
     *
     * [PROSES]
     * Mengambil daftar peminjaman yang berstatus 'Disetujui' dan belum memiliki record pengembalian.
     *
     * [OUTPUT]
     * View 'admin.pengembalian.create' membawa koleksi $peminjamanList.
     */
    public function create(): View
    {
        $peminjamanList = Peminjaman::with(['user', 'alat'])
            ->where('status', 'Disetujui')
            ->doesntHave('pengembalian')
            ->orderBy('id_peminjaman', 'desc')
            ->get();

        return view('admin.pengembalian.create', compact('peminjamanList'));
    }

    /**
     * Memproses data pengembalian alat baru menggunakan Stored Procedure dan Database Transaction.
     *
     * [INPUT]
     * Request $request:
     * - 'id_peminjaman' (int, required, exists:peminjaman)
     * - 'tgl_kembali_aktual' (date, required)
     * - 'kondisi_kembali' (enum: 'Baik', 'Rusak Ringan', 'Rusak Berat', required)
     * - 'catatan' (string, nullable)
     *
     * [PROSES]
     * 1. Validasi input request.
     * 2. Buka DB::beginTransaction().
     * 3. Eksekusi Stored Procedure sp_proses_pengembalian(?,?,?,?) via DB::statement().
     *    (Stored Procedure otomatis memanggil fn_hitung_denda, menginsert data ke pengembalian,
     *    dan memicu trg_after_insert_pengembalian untuk mengubah status peminjaman serta mengembalikan stok alat).
     * 4. DB::commit() dan catat log aktivitas.
     * 5. Tangkap Exception jika gagal lalu jalankan DB::rollBack().
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.pengembalian.index' dengan pesan status.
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
                return back()->withInput()->with('error', 'Hanya peminjaman berstatus Disetujui yang dapat dikembalikan.');
            }

            // Panggil Stored Procedure MySQL sp_proses_pengembalian
            DB::statement('CALL sp_proses_pengembalian(?, ?, ?, ?)', [
                $validated['id_peminjaman'],
                $validated['tgl_kembali_aktual'],
                $validated['kondisi_kembali'],
                $validated['catatan'] ?? ''
            ]);

            DB::commit();

            LogService::log(
                'Proses Pengembalian (Admin)',
                "Admin memproses pengembalian peminjaman ID #{$validated['id_peminjaman']} via Stored Procedure."
            );

            return redirect()->route('admin.pengembalian.index')->with('success', 'Transaksi pengembalian alat berhasil diproses dan stok alat telah diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan formulir edit catatan atau kondisi pengembalian.
     *
     * [INPUT]
     * int $id (Primary Key id_pengembalian)
     *
     * [PROSES]
     * Mengambil model Pengembalian dengan relasi peminjaman.
     *
     * [OUTPUT]
     * View 'admin.pengembalian.edit' membawa model $pengembalian.
     */
    public function edit(int $id): View
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])->findOrFail($id);
        return view('admin.pengembalian.edit', compact('pengembalian'));
    }

    /**
     * Memperbarui denda, kondisi, atau catatan transaksi pengembalian.
     *
     * [INPUT]
     * Request $request:
     * - 'total_denda' (numeric, required, min 0)
     * - 'kondisi_kembali' (enum: 'Baik', 'Rusak Ringan', 'Rusak Berat', required)
     * - 'catatan' (string, nullable)
     * int $id (Primary Key id_pengembalian)
     *
     * [PROSES]
     * 1. Validasi input request.
     * 2. Perbarui data pengembalian.
     * 3. Catat aktivitas pembaruan ke log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.pengembalian.index'.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $pengembalian = Pengembalian::findOrFail($id);

        $validated = $request->validate([
            'total_denda' => ['required', 'numeric', 'min:0'],
            'kondisi_kembali' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'catatan' => ['nullable', 'string'],
        ]);

        $pengembalian->update($validated);

        LogService::log(
            'Koreksi Pengembalian (Admin)',
            "Admin memperbarui data pengembalian ID #{$id} (Total Denda: Rp " . number_format($validated['total_denda'], 0, ',', '.') . ")."
        );

        return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil diperbarui.');
    }

    /**
     * Menghapus transaksi pengembalian dari database.
     *
     * [INPUT]
     * int $id (Primary Key id_pengembalian)
     *
     * [PROSES]
     * 1. Buka DB::beginTransaction().
     * 2. Ambil data pengembalian dan peminjaman terkait.
     * 3. Kembalikan status peminjaman menjadi 'Disetujui' dan kurangi stok alat kembali.
     * 4. Hapus data pengembalian.
     * 5. Commit transaksi.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.pengembalian.index'.
     */
    public function destroy(int $id): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $pengembalian = Pengembalian::with('peminjaman')->findOrFail($id);
            $peminjaman = $pengembalian->peminjaman;

            if ($peminjaman) {
                $peminjaman->status = 'Disetujui';
                $peminjaman->save();

                $alat = Alat::where('id_alat', $peminjaman->id_alat)->lockForUpdate()->first();
                if ($alat) {
                    $alat->stok_tersedia -= $peminjaman->jumlah_pinjam;
                    $alat->save();
                }
            }

            $pengembalian->delete();

            DB::commit();

            LogService::log(
                'Hapus Pengembalian (Admin)',
                "Admin menghapus transaksi pengembalian ID #{$id}."
            );

            return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data pengembalian: ' . $e->getMessage());
        }
    }
}

