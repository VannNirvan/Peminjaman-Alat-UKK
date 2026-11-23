<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat';
    protected $primaryKey = 'id_alat';

    protected $fillable = [
        'id_kategori',
        'kode_alat',
        'nama_alat',
        'stok_total',
        'stok_tersedia',
        'denda_per_hari',
        'kondisi',
    ];

    protected $casts = [
        'stok_total' => 'integer',
        'stok_tersedia' => 'integer',
        'denda_per_hari' => 'decimal:2',
    ];

    /**
     * Kategori alat
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Riwayat peminjaman untuk alat ini
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_alat', 'id_alat');
    }

    /**
     * Lokasi ruangan penyimpanan berdasarkan kategori / jenis alat sekolah (tanpa mengubah skema DB).
     */
    public function getRuanganAttribute(): string
    {
        return self::resolveRuangan($this->kategori->nama_kategori ?? '', $this->nama_alat ?? '');
    }

    public static function daftarRuangan(): array
    {
        return [
            'Ruang Multimedia & Kelas',
            'Laboratorium IPA & Sains',
            'Gudang Olahraga & Lapangan',
            'Aula & Ruang Kesenian',
        ];
    }

    public static function resolveRuangan(string $kategori = '', string $nama = ''): string
    {
        $gabung = strtolower($kategori . ' ' . $nama);

        if (str_contains($gabung, 'laboratorium') || str_contains($gabung, 'ipa') || str_contains($gabung, 'sains') || str_contains($gabung, 'mikroskop') || str_contains($gabung, 'neraca') || str_contains($gabung, 'anatomi')) {
            return 'Laboratorium IPA & Sains';
        }
        if (str_contains($gabung, 'olahraga') || str_contains($gabung, 'penjaskes') || str_contains($gabung, 'basket') || str_contains($gabung, 'futsal') || str_contains($gabung, 'raket') || str_contains($gabung, 'stopwatch')) {
            return 'Gudang Olahraga & Lapangan';
        }
        if (str_contains($gabung, 'kesenian') || str_contains($gabung, 'upacara') || str_contains($gabung, 'megaphone') || str_contains($gabung, 'keyboard') || str_contains($gabung, 'kabel')) {
            return 'Aula & Ruang Kesenian';
        }
        if (str_contains($gabung, 'multimedia') || str_contains($gabung, 'kelas') || str_contains($gabung, 'proyektor') || str_contains($gabung, 'layar') || str_contains($gabung, 'presenter') || str_contains($gabung, 'speaker')) {
            return 'Ruang Multimedia & Kelas';
        }

        return $kategori !== '' ? 'Ruang ' . $kategori : 'Ruang Sarpras Utama';
    }

    /**
     * Smart Image Auto-Matcher berdasarkan kata kunci nama alat (prioritas utama) lalu kategori
     */
    public function getImageUrlAttribute(): string
    {
        return self::resolveImageUrl($this->nama_alat ?? '', $this->kategori->nama_kategori ?? '');
    }

    public static function resolveImageUrl(string $nama = '', string $kategori = ''): string
    {
        $namaLower = strtolower($nama);
        $katLower  = strtolower($kategori);

        // TAHAP 1: Cocokkan spesifik berdasarkan Nama Alat terlebih dahulu agar tidak tercampur nama kategori
        if (str_contains($namaLower, 'layar') || str_contains($namaLower, 'tripod') || str_contains($namaLower, 'screen')) {
            return asset('images/alat/layar.jpg');
        }
        if (str_contains($namaLower, 'proyektor') || str_contains($namaLower, 'infocus') || str_contains($namaLower, 'epson')) {
            return asset('images/alat/proyektor.jpg');
        }
        if (str_contains($namaLower, 'laser') || str_contains($namaLower, 'presenter') || str_contains($namaLower, 'pointer') || str_contains($namaLower, 'logitech')) {
            return asset('images/alat/laser.jpg');
        }
        if (str_contains($namaLower, 'megaphone') || str_contains($namaLower, 'toa') || str_contains($namaLower, 'pengeras')) {
            return asset('images/alat/megaphone.jpg');
        }
        if (str_contains($namaLower, 'speaker') || str_contains($namaLower, 'audio') || str_contains($namaLower, 'mic')) {
            return asset('images/alat/speaker.jpg');
        }
        if (str_contains($namaLower, 'basket') || str_contains($namaLower, 'molten')) {
            return asset('images/alat/basket.jpg');
        }
        if (str_contains($namaLower, 'futsal') || str_contains($namaLower, 'sepak') || str_contains($namaLower, 'mikasa') || str_contains($namaLower, 'bola')) {
            return asset('images/alat/futsal.jpg');
        }
        if (str_contains($namaLower, 'raket') || str_contains($namaLower, 'bulutangkis') || str_contains($namaLower, 'badminton') || str_contains($namaLower, 'yonex')) {
            return asset('images/alat/raket.jpg');
        }
        if (str_contains($namaLower, 'stopwatch') || str_contains($namaLower, 'timer') || str_contains($namaLower, 'casio')) {
            return asset('images/alat/stopwatch.jpg');
        }
        if (str_contains($namaLower, 'mikroskop') || str_contains($namaLower, 'binokuler') || str_contains($namaLower, 'monokuler')) {
            return asset('images/alat/mikroskop.jpg');
        }
        if (str_contains($namaLower, 'neraca') || str_contains($namaLower, 'timbangan') || str_contains($namaLower, 'ohaus')) {
            return asset('images/alat/neraca.jpg');
        }
        if (str_contains($namaLower, 'anatomi') || str_contains($namaLower, 'rangka') || str_contains($namaLower, 'torso') || str_contains($namaLower, 'kerangka')) {
            return asset('images/alat/anatomi.jpg');
        }
        if (str_contains($namaLower, 'keyboard') || str_contains($namaLower, 'yamaha') || str_contains($namaLower, 'piano') || str_contains($namaLower, 'musik')) {
            return asset('images/alat/keyboard.jpg');
        }
        if (str_contains($namaLower, 'kabel') || str_contains($namaLower, 'listrik') || str_contains($namaLower, 'roll') || str_contains($namaLower, 'terminal')) {
            return asset('images/alat/kabel.jpg');
        }
        if (str_contains($namaLower, 'kamera') || str_contains($namaLower, 'dslr') || str_contains($namaLower, 'canon') || str_contains($namaLower, 'sony')) {
            return asset('images/alat/kamera.jpg');
        }
        if (str_contains($namaLower, 'laptop') || str_contains($namaLower, 'komputer') || str_contains($namaLower, 'chromebook')) {
            return asset('images/alat/laptop.jpg');
        }
        if (str_contains($namaLower, 'globe') || str_contains($namaLower, 'peta') || str_contains($namaLower, 'atlas')) {
            return asset('images/alat/globe.jpg');
        }
        if (str_contains($namaLower, 'buku') || str_contains($namaLower, 'modul') || str_contains($namaLower, 'ensiklopedia')) {
            return asset('images/alat/buku.jpg');
        }

        // TAHAP 2: Fallback berdasarkan Kategori Alat jika nama barang baru belum terdaftar spesifik
        if (str_contains($katLower, 'multimedia')) {
            return asset('images/alat/proyektor.jpg');
        }
        if (str_contains($katLower, 'olahraga') || str_contains($katLower, 'penjaskes')) {
            return asset('images/alat/basket.jpg');
        }
        if (str_contains($katLower, 'laboratorium') || str_contains($katLower, 'ipa') || str_contains($katLower, 'sains')) {
            return asset('images/alat/mikroskop.jpg');
        }
        if (str_contains($katLower, 'kesenian') || str_contains($katLower, 'upacara')) {
            return asset('images/alat/keyboard.jpg');
        }

        return asset('images/alat/proyektor.jpg');
    }
}
