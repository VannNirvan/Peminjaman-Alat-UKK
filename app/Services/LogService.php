<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class LogService
{
    /**
     * Mencatat aktivitas pengguna ke tabel log_aktivitas.
     *
     * [INPUT]
     * - $aksi: string (Nama aksi atau modul, misal: 'Login', 'Tambah Alat')
     * - $deskripsi: string (Rincian pesan aktivitas yang dilakukan)
     * - $id_user: int|null (Opsional, ID pengguna. Jika null akan diambil dari Auth::id())
     *
     * [PROSES]
     * Menyimpan data log aktivitas baru ke database menggunakan model LogAktivitas.
     *
     * [OUTPUT]
     * LogAktivitas (Objek log yang baru dibuat)
     */
    public static function log(string $aksi, string $deskripsi, ?int $id_user = null): LogAktivitas
    {
        $userId = $id_user ?? Auth::id();

        return LogAktivitas::create([
            'id_user' => $userId,
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
            'waktu' => now(),
        ]);
    }
}

