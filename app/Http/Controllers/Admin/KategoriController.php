<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori alat beserta jumlah alat yang terkait.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Kata kunci pencarian nama kategori.
     *
     * [PROSES]
     * 1. Mengambil query kategori dengan agregasi count alat menggunakan withCount('alat').
     * 2. Menerapkan pencarian nama kategori jika ada.
     * 3. Menerapkan paginasi 10 item per halaman.
     *
     * [OUTPUT]
     * View 'admin.kategori.index' membawa data $kategori dan parameter pencarian.
     */
    public function index(Request $request): View
    {
        $query = Kategori::withCount('alat');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where('nama_kategori', 'like', "%{$keyword}%");
        }

        $kategori = $query->orderBy('nama_kategori', 'asc')->paginate(10)->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    /**
     * Menampilkan formulir pembuatan kategori alat baru.
     *
     * [INPUT]
     * Tidak menerima parameter eksternal.
     *
     * [PROSES]
     * Mengembalikan tampilan Blade pembuatan kategori.
     *
     * [OUTPUT]
     * View 'admin.kategori.create'.
     */
    public function create(): View
    {
        return view('admin.kategori.create');
    }

    /**
     * Menyimpan data kategori baru ke database.
     *
     * [INPUT]
     * Request $request:
     * - 'nama_kategori' (string, required, max 100)
     * - 'deskripsi' (string, nullable)
     *
     * [PROSES]
     * 1. Validasi masukan data kategori.
     * 2. Buat record baru di tabel kategori.
     * 3. Catat aktivitas pembuatan kategori ke log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.kategori.index' disertai notifikasi sukses.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $kategori = Kategori::create($validated);

        LogService::log(
            'Tambah Kategori',
            "Admin menambahkan kategori baru: '{$kategori->nama_kategori}' (ID #{$kategori->id_kategori})."
        );

        return redirect()->route('admin.kategori.index')->with('success', "Kategori '{$kategori->nama_kategori}' berhasil ditambahkan!");
    }

    /**
     * Menampilkan formulir edit data kategori.
     *
     * [INPUT]
     * int $id (Primary Key id_kategori)
     *
     * [PROSES]
     * Mengambil record kategori berdasarkan ID.
     *
     * [OUTPUT]
     * View 'admin.kategori.edit' membawa model $kategori.
     */
    public function edit(int $id): View
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    /**
     * Memperbarui data kategori di database.
     *
     * [INPUT]
     * Request $request:
     * - 'nama_kategori' (string, required, max 100)
     * - 'deskripsi' (string, nullable)
     * int $id (Primary Key id_kategori)
     *
     * [PROSES]
     * 1. Validasi masukan form.
     * 2. Update atribut nama_kategori dan deskripsi.
     * 3. Catat log aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.kategori.index' dengan pesan sukses.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kategori->update($validated);

        LogService::log(
            'Update Kategori',
            "Admin memperbarui data kategori: '{$kategori->nama_kategori}' (ID #{$kategori->id_kategori})."
        );

        return redirect()->route('admin.kategori.index')->with('success', "Kategori '{$kategori->nama_kategori}' berhasil diperbarui!");
    }

    /**
     * Menghapus data kategori dari database dengan pencegahan integritas referensial.
     *
     * [INPUT]
     * int $id (Primary Key id_kategori)
     *
     * [PROSES]
     * 1. Periksa apakah kategori masih memiliki relasi dengan alat (stok/master alat).
     * 2. Jika masih ada alat terikat, gagalkan penghapusan dan beri peringatan ke pengguna.
     * 3. Jika tidak ada relasi alat, hapus kategori dan catat ke log_aktivitas.
     *
     * [OUTPUT]
     * RedirectResponse ke rute 'admin.kategori.index' dengan pesan sukses atau error.
     */
    public function destroy(int $id): RedirectResponse
    {
        $kategori = Kategori::withCount('alat')->findOrFail($id);

        if ($kategori->alat_count > 0) {
            return back()->with('error', "Kategori '{$kategori->nama_kategori}' tidak dapat dihapus karena masih digunakan oleh {$kategori->alat_count} data alat.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        LogService::log(
            'Hapus Kategori',
            "Admin menghapus kategori: '{$nama}' (ID #{$id})."
        );

        return redirect()->route('admin.kategori.index')->with('success', "Kategori '{$nama}' berhasil dihapus.");
    }
}

