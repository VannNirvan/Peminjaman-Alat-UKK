<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AlatController extends Controller
{
    /**
     * Menampilkan daftar inventaris alat lengkap dengan relasi kategori dan paginasi.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Pencarian nama alat atau kode alat.
     * - 'id_kategori' (int, opsional): Filter kategori.
     * - 'kondisi' (string, opsional): Filter kondisi ('Baik', 'Rusak Ringan', 'Rusak Berat').
     *
     * [PROSES]
     * 1. Query builder dengan Eager Loading with('kategori') untuk mencegah query N+1.
     * 2. Filter berdasarkan parameter pencarian, kategori, dan kondisi.
     * 3. Ambil data dengan paginate(10).
     *
     * [OUTPUT]
     * View 'admin.alat.index' membawa data $alat dan list $kategoriList.
     */
    public function index(Request $request): View
    {
        $query = Alat::with('kategori');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_alat', 'like', "%{$keyword}%")
                  ->orWhere('kode_alat', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->input('id_kategori'));
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->input('kondisi'));
        }

        $alat = $query->orderBy('id_alat', 'desc')->paginate(10)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('admin.alat.index', compact('alat', 'kategoriList'));
    }

    /**
     * Menampilkan formulir penambahan alat baru.
     *
     * [INPUT]
     * Tidak menerima parameter input eksternal.
     *
     * [PROSES]
     * Mengambil daftar seluruh kategori untuk pilihan dropdown pada form.
     *
     * [OUTPUT]
     * View 'admin.alat.create' membawa koleksi $kategoriList.
     */
    public function create(): View
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        return view('admin.alat.create', compact('kategoriList'));
    }

    /**
     * Menyimpan data alat inventaris baru ke database.
     *
     * [INPUT]
     * Request $request:
     * - 'kode_alat' (string, required, unique, max 30)
     * - 'nama_alat' (string, required, max 150)
     * - 'id_kategori' (int, required, exists:kategori,id_kategori)
     * - 'stok_total' (int, required, min 1)
     * - 'stok_tersedia' (int, required, min 0, max stok_total)
     * - 'denda_per_hari' (numeric, required, min 0)
     * - 'kondisi' (enum: 'Baik', 'Rusak Ringan', 'Rusak Berat', required)
     *
     * [PROSES]
     * 1. Validasi masukan formulir sesuai ketentuan schema database.
     * 2. Insert data alat baru.
     * 3. Catat aktivitas penambahan alat ke log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.alat.index' dengan pesan notifikasi sukses.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:30', 'unique:alat,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'stok_total' => ['required', 'integer', 'min:1'],
            'stok_tersedia' => ['required', 'integer', 'min:0', 'lte:stok_total'],
            'denda_per_hari' => ['required', 'numeric', 'min:0'],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
        ], [
            'kode_alat.unique' => 'Kode alat tersebut sudah terdaftar.',
            'stok_tersedia.lte' => 'Stok tersedia tidak boleh melebihi stok total.',
        ]);

        $alat = Alat::create($validated);

        LogService::log(
            'Tambah Alat',
            "Admin menambahkan alat baru: '{$alat->nama_alat}' (Kode: {$alat->kode_alat}, Stok Total: {$alat->stok_total})."
        );

        return redirect()->route('admin.alat.index')->with('success', "Alat '{$alat->nama_alat}' berhasil ditambahkan ke inventaris!");
    }

    /**
     * Menampilkan formulir edit data alat.
     *
     * [INPUT]
     * int $id (Primary Key id_alat)
     *
     * [PROSES]
     * Mengambil model Alat beserta list seluruh kategori untuk pilihan dropdown.
     *
     * [OUTPUT]
     * View 'admin.alat.edit' membawa data $alat dan $kategoriList.
     */
    public function edit(int $id): View
    {
        $alat = Alat::findOrFail($id);
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        return view('admin.alat.edit', compact('alat', 'kategoriList'));
    }

    /**
     * Memperbarui informasi data alat di inventaris.
     *
     * [INPUT]
     * Request $request (Data update formulir)
     * int $id (Primary Key id_alat)
     *
     * [PROSES]
     * 1. Validasi masukan data dengan pengecualian unique kode_alat pada id saat ini.
     * 2. Perbarui record alat.
     * 3. Catat aktivitas pembaruan ke log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.alat.index' disertai notifikasi sukses.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $alat = Alat::findOrFail($id);

        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:30', Rule::unique('alat', 'kode_alat')->ignore($alat->id_alat, 'id_alat')],
            'nama_alat' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'stok_total' => ['required', 'integer', 'min:1'],
            'stok_tersedia' => ['required', 'integer', 'min:0', 'lte:stok_total'],
            'denda_per_hari' => ['required', 'numeric', 'min:0'],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
        ], [
            'stok_tersedia.lte' => 'Stok tersedia tidak boleh melebihi stok total.',
        ]);

        $alat->update($validated);

        LogService::log(
            'Update Alat',
            "Admin memperbarui data alat: '{$alat->nama_alat}' (Kode: {$alat->kode_alat}, ID #{$alat->id_alat})."
        );

        return redirect()->route('admin.alat.index')->with('success', "Data alat '{$alat->nama_alat}' berhasil diperbarui!");
    }

    /**
     * Menghapus alat dari inventaris.
     *
     * [INPUT]
     * int $id (Primary Key id_alat)
     *
     * [PROSES]
     * 1. Cek apakah alat masih memiliki transaksi peminjaman aktif ('Pending' atau 'Disetujui').
     * 2. Jika ada, gagalkan penghapusan dan tampilkan pesan kesalahan.
     * 3. Jika tidak ada peminjaman aktif, hapus alat dan catat log aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.alat.index'.
     */
    public function destroy(int $id): RedirectResponse
    {
        $alat = Alat::findOrFail($id);

        $peminjamanAktif = $alat->peminjaman()
            ->whereIn('status', ['Pending', 'Disetujui'])
            ->count();

        if ($peminjamanAktif > 0) {
            return back()->with('error', "Alat '{$alat->nama_alat}' tidak dapat dihapus karena sedang dalam proses peminjaman aktif ({$peminjamanAktif} transaksi).");
        }

        $nama = $alat->nama_alat;
        $kode = $alat->kode_alat;
        $alat->delete();

        LogService::log(
            'Hapus Alat',
            "Admin menghapus alat: '{$nama}' (Kode: {$kode}, ID #{$id})."
        );

        return redirect()->route('admin.alat.index')->with('success', "Alat '{$nama}' telah dihapus dari inventaris.");
    }
}

