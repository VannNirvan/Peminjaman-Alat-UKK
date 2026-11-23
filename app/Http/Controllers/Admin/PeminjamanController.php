<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan seluruh riwayat transaksi peminjaman alat dengan filter dan paginasi.
     *
     * [INPUT]
     * Request $request:
     * - 'status' (string, opsional): Filter status ('Pending', 'Disetujui', 'Ditolak', 'Dikembalikan').
     * - 'q' (string, opsional): Pencarian nama peminjam atau nama alat.
     *
     * [PROSES]
     * 1. Query builder dengan Eager Loading with(['user', 'petugas', 'alat.kategori', 'pengembalian'])
     *    untuk mencegah terjadinya query N+1 problem.
     * 2. Terapkan filter status dan kata kunci pencarian.
     * 3. Urutkan berdasarkan ID terbaru dan gunakan paginate(10).
     *
     * [OUTPUT]
     * View 'admin.peminjaman.index' membawa koleksi $peminjaman dan list opsi.
     */
    public function index(Request $request): View
    {
        $activeStatus = $request->input('status', '');
        if ($activeStatus === '' && $request->input('filter') === 'terlambat') {
            $activeStatus = 'Terlambat';
        }

        $counts = [
            'semua' => Peminjaman::count(),
            'aktif' => Peminjaman::where('status', 'Disetujui')->count(),
            'terlambat' => Peminjaman::where('status', 'Disetujui')
                ->whereDate('tgl_rencana_kembali', '<', today())
                ->count(),
            'pending' => Peminjaman::where('status', 'Pending')->count(),
            'dikembalikan' => Peminjaman::where('status', 'Dikembalikan')->count(),
        ];

        $query = Peminjaman::with(['user', 'petugas', 'alat.kategori', 'pengembalian']);

        if ($activeStatus === 'Terlambat') {
            $query->where('status', 'Disetujui')
                ->whereDate('tgl_rencana_kembali', '<', today());
        } elseif ($activeStatus !== '') {
            $query->where('status', $activeStatus);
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

        if ($activeStatus === 'Terlambat' || $activeStatus === 'Disetujui') {
            $query->orderBy('tgl_rencana_kembali', 'asc');
        } else {
            $query->orderBy('id_peminjaman', 'desc');
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        return view('admin.peminjaman.index', compact('peminjaman', 'activeStatus', 'counts'));
    }

    /**
     * Menampilkan formulir tambah data transaksi peminjaman manual.
     *
     * [INPUT]
     * Tidak menerima input eksternal.
     *
     * [PROSES]
     * Mengambil daftar peminjam (role = 'peminjam') dan seluruh inventaris alat aktif.
     *
     * [OUTPUT]
     * View 'admin.peminjaman.create' membawa $peminjamList dan $alatList.
     */
    public function create(): View
    {
        $peminjamList = User::where('role', 'peminjam')->orderBy('nama_lengkap')->get();
        $alatList = Alat::where('stok_tersedia', '>', 0)->orderBy('nama_alat')->get();

        return view('admin.peminjaman.create', compact('peminjamList', 'alatList'));
    }

    /**
     * Menyimpan transaksi peminjaman baru dengan perlindungan Database Transaction.
     *
     * [INPUT]
     * Request $request:
     * - 'id_user' (int, required, exists:users)
     * - 'id_alat' (int, required, exists:alat)
     * - 'jumlah_pinjam' (int, required, min 1)
     * - 'tgl_pinjam' (date, required)
     * - 'tgl_rencana_kembali' (date, required, after_or_equal:tgl_pinjam)
     * - 'status' (enum: 'Pending', 'Disetujui', required)
     * - 'keperluan' (string, nullable)
     *
     * [PROSES]
     * 1. Validasi input formulir.
     * 2. Buka DB::beginTransaction().
     * 3. Kunci record alat untuk update (lockForUpdate) dan pastikan ketersediaan stok.
     * 4. Jika disetujui langsung, kurangi stok dan catat petugas penyetuju.
     * 5. Buat record peminjaman.
     * 6. Commit transaksi database dan catat log.
     * 7. Tangkap exception dan rollback jika terjadi kegagalan.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.peminjaman.index' dengan pesan status.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_user' => ['required', 'exists:users,id_user'],
            'id_alat' => ['required', 'exists:alat,id_alat'],
            'jumlah_pinjam' => ['required', 'integer', 'min:1'],
            'tgl_pinjam' => ['required', 'date'],
            'tgl_rencana_kembali' => ['required', 'date', 'after_or_equal:tgl_pinjam'],
            'status' => ['required', Rule::in(['Pending', 'Disetujui'])],
            'keperluan' => ['nullable', 'string'],
        ], [
            'tgl_rencana_kembali.after_or_equal' => 'Tanggal rencana kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        DB::beginTransaction();
        try {
            $alat = Alat::where('id_alat', $validated['id_alat'])->lockForUpdate()->firstOrFail();

            if ($alat->stok_tersedia < $validated['jumlah_pinjam']) {
                DB::rollBack();
                return back()->withInput()->with('error', "Stok alat '{$alat->nama_alat}' tidak mencukupi (Tersedia: {$alat->stok_tersedia}, Diminta: {$validated['jumlah_pinjam']}).");
            }

            $idPetugas = ($validated['status'] === 'Disetujui') ? Auth::id() : null;

            $peminjaman = Peminjaman::create([
                'id_user' => $validated['id_user'],
                'id_petugas' => $idPetugas,
                'id_alat' => $validated['id_alat'],
                'jumlah_pinjam' => $validated['jumlah_pinjam'],
                'tgl_pinjam' => $validated['tgl_pinjam'],
                'tgl_rencana_kembali' => $validated['tgl_rencana_kembali'],
                'status' => 'Pending',
                'keperluan' => $validated['keperluan'] ?? null,
            ]);

            // Jika status yang dipilih adalah 'Disetujui', update agar trigger trg_after_approve_peminjaman terpanggil
            if ($validated['status'] === 'Disetujui') {
                $peminjaman->status = 'Disetujui';
                $peminjaman->id_petugas = Auth::id();
                $peminjaman->save();
            }

            DB::commit();

            LogService::log(
                'Tambah Peminjaman (Admin)',
                "Admin menginputkan peminjaman ID #{$peminjaman->id_peminjaman} untuk user ID #{$peminjaman->id_user} (Status: {$peminjaman->status})."
            );

            return redirect()->route('admin.peminjaman.index')->with('success', "Data peminjaman ID #{$peminjaman->id_peminjaman} berhasil disimpan!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat menyimpan peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan formulir edit/koreksi peminjaman.
     *
     * [INPUT]
     * int $id (Primary Key id_peminjaman)
     *
     * [PROSES]
     * Mengambil model Peminjaman dengan relasi terkait serta daftar alat.
     *
     * [OUTPUT]
     * View 'admin.peminjaman.edit' membawa data $peminjaman dan daftar opsi.
     */
    public function edit(int $id): View
    {
        $peminjaman = Peminjaman::with(['user', 'alat', 'pengembalian'])->findOrFail($id);
        $alatList = Alat::orderBy('nama_alat')->get();

        return view('admin.peminjaman.edit', compact('peminjaman', 'alatList'));
    }

    /**
     * Memperbarui transaksi peminjaman (koreksi data atau status).
     *
     * [INPUT]
     * Request $request (Data status baru, tanggal kembali, dan keperluan)
     * int $id (Primary Key id_peminjaman)
     *
     * [PROSES]
     * 1. Validasi input request.
     * 2. Buka DB::beginTransaction().
     * 3. Periksa transisi status (misal dari Pending ke Disetujui atau sebaliknya)
     *    dan lakukan penyesuaian stok alat secara aman.
     * 4. Simpan perubahan ke database.
     * 5. Commit transaksi.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.peminjaman.index'.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $validated = $request->validate([
            'tgl_pinjam' => ['required', 'date'],
            'tgl_rencana_kembali' => ['required', 'date', 'after_or_equal:tgl_pinjam'],
            'status' => ['required', Rule::in(['Pending', 'Disetujui', 'Ditolak', 'Dikembalikan'])],
            'keperluan' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();
        try {
            $oldStatus = $peminjaman->status;
            $newStatus = $validated['status'];

            // Jika berubah dari Disetujui menjadi Ditolak atau Pending, pulihkan stok alat
            if ($oldStatus === 'Disetujui' && in_array($newStatus, ['Pending', 'Ditolak'])) {
                $alat = Alat::where('id_alat', $peminjaman->id_alat)->lockForUpdate()->first();
                if ($alat) {
                    $alat->stok_tersedia += $peminjaman->jumlah_pinjam;
                    $alat->save();
                }
            }

            // Jika berubah dari Pending/Ditolak menjadi Disetujui, kurangi stok alat
            if (in_array($oldStatus, ['Pending', 'Ditolak']) && $newStatus === 'Disetujui') {
                $alat = Alat::where('id_alat', $peminjaman->id_alat)->lockForUpdate()->first();
                if (!$alat || $alat->stok_tersedia < $peminjaman->jumlah_pinjam) {
                    DB::rollBack();
                    return back()->with('error', "Stok alat tidak mencukupi untuk menyetujui peminjaman ini.");
                }
                $peminjaman->id_petugas = Auth::id();
            }

            $peminjaman->tgl_pinjam = $validated['tgl_pinjam'];
            $peminjaman->tgl_rencana_kembali = $validated['tgl_rencana_kembali'];
            $peminjaman->status = $newStatus;
            $peminjaman->keperluan = $validated['keperluan'] ?? null;
            $peminjaman->save();

            DB::commit();

            LogService::log(
                'Koreksi Peminjaman (Admin)',
                "Admin memperbarui peminjaman ID #{$id} dari status '{$oldStatus}' menjadi '{$newStatus}'."
            );

            return redirect()->route('admin.peminjaman.index')->with('success', "Data peminjaman ID #{$id} berhasil diperbarui.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus transaksi peminjaman dari sistem.
     *
     * [INPUT]
     * int $id (Primary Key id_peminjaman)
     *
     * [PROSES]
     * 1. Buka DB::beginTransaction().
     * 2. Jika status peminjaman adalah 'Disetujui', kembalikan stok alat terlebih dahulu.
     * 3. Hapus record peminjaman.
     * 4. Commit transaksi dan catat log.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.peminjaman.index'.
     */
    public function destroy(int $id): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // Jika peminjaman sedang aktif disetujui, kembalikan stok alatnya
            if ($peminjaman->status === 'Disetujui') {
                $alat = Alat::where('id_alat', $peminjaman->id_alat)->lockForUpdate()->first();
                if ($alat) {
                    $alat->stok_tersedia += $peminjaman->jumlah_pinjam;
                    $alat->save();
                }
            }

            $peminjaman->delete();

            DB::commit();

            LogService::log(
                'Hapus Peminjaman (Admin)',
                "Admin menghapus transaksi peminjaman ID #{$id}."
            );

            return redirect()->route('admin.peminjaman.index')->with('success', "Data peminjaman ID #{$id} berhasil dihapus.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus peminjaman: ' . $e->getMessage());
        }
    }
}

