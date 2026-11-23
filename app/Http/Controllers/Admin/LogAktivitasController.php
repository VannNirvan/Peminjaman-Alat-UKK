<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogAktivitasController extends Controller
{
    /**
     * Menampilkan daftar riwayat aktivitas sistem (Audit Trail) dengan paginasi.
     *
     * [INPUT]
     * Request $request:
     * - 'q' (string, opsional): Pencarian nama aksi atau deskripsi log.
     * - 'tgl_mulai' (date, opsional): Filter waktu awal aktivitas.
     * - 'tgl_selesai' (date, opsional): Filter waktu akhir aktivitas.
     *
     * [PROSES]
     * 1. Query builder model LogAktivitas dengan Eager Loading with('user')
     *    untuk mencegah terjadinya query N+1.
     * 2. Menerapkan filter pencarian teks dan rentang tanggal waktu aktivitas.
     * 3. Urutkan berdasarkan id_log desc (aktivitas terbaru di paling atas).
     * 4. Batasi data dengan pagination 15 baris per halaman.
     *
     * [OUTPUT]
     * View 'admin.logs.index' membawa koleksi paginasi $logs.
     */
    public function index(Request $request): View
    {
        $query = LogAktivitas::with('user');

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('aksi', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%")
                  ->orWhereHas('user', function ($u) use ($keyword) {
                      $u->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('username', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('waktu', '>=', $request->input('tgl_mulai'));
        }

        if ($request->filled('tgl_selesai')) {
            $query->whereDate('waktu', '<=', $request->input('tgl_selesai'));
        }

        $logs = $query->orderBy('id_log', 'desc')->paginate(15)->withQueryString();

        return view('admin.logs.index', compact('logs'));
    }
}

