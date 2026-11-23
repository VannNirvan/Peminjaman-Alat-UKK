<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_user',
        'id_petugas',
        'id_alat',
        'jumlah_pinjam',
        'tgl_pinjam',
        'tgl_rencana_kembali',
        'status',
        'keperluan',
    ];

    protected $casts = [
        'jumlah_pinjam' => 'integer',
        'tgl_pinjam' => 'date',
        'tgl_rencana_kembali' => 'date',
    ];

    /**
     * Peminjam alat (User dengan role peminjam)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Petugas yang menyetujui / memproses
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    /**
     * Alat yang dipinjam
     */
    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }

    /**
     * Transaksi pengembalian terkait peminjaman ini
     */
    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }
}

