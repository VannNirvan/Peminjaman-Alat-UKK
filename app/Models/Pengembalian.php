<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    protected $fillable = [
        'id_peminjaman',
        'tgl_kembali_aktual',
        'terlambat_hari',
        'total_denda',
        'kondisi_kembali',
        'catatan',
    ];

    protected $casts = [
        'tgl_kembali_aktual' => 'date',
        'terlambat_hari' => 'integer',
        'total_denda' => 'decimal:2',
    ];

    /**
     * Peminjaman yang dikembalikan
     */
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
}

