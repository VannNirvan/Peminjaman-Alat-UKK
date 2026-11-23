<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman depan publik (Landing Page).
     *
     * [INPUT]
     * Tidak menerima input eksternal.
     *
     * [PROSES]
     * 1. Menghitung statistik riil sistem (Total Alat, Kategori, Transaksi Selesai).
     * 2. Mengambil sampel alat unggulan yang tersedia untuk katalog showcase.
     *
     * [OUTPUT]
     * View 'landing' membawa variabel ringkasan data inventaris.
     */
    public function index(): View
    {
        $totalAlat = Alat::count();
        $totalKategori = Kategori::count();
        $totalTersedia = Alat::where('stok_tersedia', '>', 0)->count();
        $totalSelesai = Peminjaman::where('status', 'Dikembalikan')->count();
        $totalUnitTersedia = (int) Alat::sum('stok_tersedia');
        $totalUnitStok = (int) Alat::sum('stok_total');

        $featuredAlat = Alat::with('kategori')
            ->orderBy('id_alat', 'asc')
            ->get();

        $kategoriList = Kategori::withCount('alat')
            ->orderBy('nama_kategori', 'asc')
            ->get();

        $ruanganList = Alat::daftarRuangan();

        return view('landing', compact(
            'totalAlat',
            'totalKategori',
            'totalTersedia',
            'totalSelesai',
            'totalUnitTersedia',
            'totalUnitStok',
            'featuredAlat',
            'kategoriList',
            'ruanganList'
        ));
    }
}

