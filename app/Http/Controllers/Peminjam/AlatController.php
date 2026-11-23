<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlatController extends Controller
{
    /**
     * Menampilkan katalog alat yang dapat dipinjam lengkap dengan pencarian dan filter kategori.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Kata kunci nama alat atau kode alat.
     * - 'id_kategori' (int, opsional): Filter berdasarkan kategori alat.
     * - 'hanya_tersedia' (bool, opsional): Hanya tampilkan yang stok_tersedia > 0.
     *
     * [PROSES]
     * 1. Inisialisasi query model Alat dengan Eager Loading with('kategori') untuk cegah N+1.
     * 2. Terapkan filter kata kunci, kategori, dan ketersediaan stok.
     * 3. Ambil data dengan paginasi 12 item per halaman.
     * 4. Ambil list seluruh kategori untuk navigasi filter.
     *
     * [OUTPUT]
     * View 'peminjam.alat.index' membawa data $alat dan $kategoriList.
     */
    public function index(Request $request): View
    {
        $query = Alat::with('kategori');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_alat', 'like', "%{$keyword}%")
                  ->orWhere('kode_alat', 'like', "%{$keyword}%")
                  ->orWhereHas('kategori', function ($kat) use ($keyword) {
                      $kat->where('nama_kategori', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->input('id_kategori'));
        }

        if ($request->filled('ruangan')) {
            $ruangan = $request->input('ruangan');
            $query->whereHas('kategori', function ($kat) use ($ruangan) {
                if (str_contains($ruangan, 'Multimedia')) {
                    $kat->where('nama_kategori', 'like', '%Multimedia%');
                } elseif (str_contains($ruangan, 'Laboratorium')) {
                    $kat->where('nama_kategori', 'like', '%Laboratorium%')->orWhere('nama_kategori', 'like', '%IPA%');
                } elseif (str_contains($ruangan, 'Olahraga')) {
                    $kat->where('nama_kategori', 'like', '%Olahraga%')->orWhere('nama_kategori', 'like', '%Penjaskes%');
                } elseif (str_contains($ruangan, 'Kesenian')) {
                    $kat->where('nama_kategori', 'like', '%Kesenian%')->orWhere('nama_kategori', 'like', '%Upacara%');
                }
            });
        }

        $ketersediaan = $request->input('ketersediaan', '');
        if ($ketersediaan === 'tersedia' || ($ketersediaan === '' && $request->has('hanya_tersedia') && $request->boolean('hanya_tersedia'))) {
            $query->where('stok_tersedia', '>', 0);
        } elseif ($ketersediaan === 'habis') {
            $query->where('stok_tersedia', '<=', 0);
        }

        $alat = $query->orderBy('nama_alat', 'asc')->paginate(12)->withQueryString();
        $kategoriList = Kategori::withCount('alat')->orderBy('nama_kategori')->get();
        $ruanganList = Alat::daftarRuangan();
        $totalSemuaAlat = Alat::count();

        return view('peminjam.alat.index', compact(
            'alat',
            'kategoriList',
            'ruanganList',
            'totalSemuaAlat',
            'ketersediaan'
        ));
    }
}

