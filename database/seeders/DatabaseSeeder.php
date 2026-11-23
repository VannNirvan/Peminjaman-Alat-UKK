<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\LogAktivitas;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic SMK Telekomunikasi DU data.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password123');

        // 1. Akun Utama UKK (Admin, Petugas, Peminjam Default) + Peminjam Siswa & Guru Realistis
        $admin = User::create([
            'nama_lengkap' => 'Administrator Sistem',
            'username' => 'admin',
            'password' => $defaultPassword,
            'role' => 'admin',
        ]);

        $petugas = User::create([
            'nama_lengkap' => 'Petugas Sarpras UKK',
            'username' => 'petugas',
            'password' => $defaultPassword,
            'role' => 'petugas',
        ]);

        $ahmad = User::create([
            'nama_lengkap' => 'Ahmad Siswa Peminjam',
            'username' => 'peminjam',
            'password' => $defaultPassword,
            'role' => 'peminjam',
        ]);

        $nadia = User::create([
            'nama_lengkap' => 'Nadia Putri Rahmawati (XI TKJ 1)',
            'username' => 'nadia.tkj',
            'password' => $defaultPassword,
            'role' => 'peminjam',
        ]);

        $bagas = User::create([
            'nama_lengkap' => 'Bagas Adi Saputra (XII RPL 2)',
            'username' => 'bagas.rpl',
            'password' => $defaultPassword,
            'role' => 'peminjam',
        ]);

        $pakHendra = User::create([
            'nama_lengkap' => 'Bapak Hendra Wijaya, S.Pd.',
            'username' => 'hendra.guru',
            'password' => $defaultPassword,
            'role' => 'peminjam',
        ]);

        $buSiti = User::create([
            'nama_lengkap' => 'Ibu Siti Aminah, S.Si.',
            'username' => 'siti.ipa',
            'password' => $defaultPassword,
            'role' => 'peminjam',
        ]);

        $rafi = User::create([
            'nama_lengkap' => 'Rafi Maulana Akbar (OSIS)',
            'username' => 'rafi.osis',
            'password' => $defaultPassword,
            'role' => 'peminjam',
        ]);

        // 2. Data Kategori Alat Sekolah
        $katMultimedia = Kategori::create([
            'nama_kategori' => 'Multimedia & Kelas',
            'deskripsi' => 'Peralatan proyektor kelas, pointer presentasi, layar infocus, dan audio pembelajaran.',
        ]);

        $katOlahraga = Kategori::create([
            'nama_kategori' => 'Olahraga & Penjaskes',
            'deskripsi' => 'Peralatan olahraga pembelajaran penjaskes, bola basket, futsal, bulutangkis, dan stopwatch.',
        ]);

        $katLaboratorium = Kategori::create([
            'nama_kategori' => 'Laboratorium IPA & Sains',
            'deskripsi' => 'Peralatan praktikum IPA sains, mikroskop siswa, neraca ohaus, dan alat peraga anatomi.',
        ]);

        $katKesenian = Kategori::create([
            'nama_kategori' => 'Kesenian & Upacara Sekolah',
            'deskripsi' => 'Peralatan upacara bendera, megaphone sekolah, keyboard musik, dan kabel perpanjangan listrik.',
        ]);

        // 3. Data Master Alat Sekolah (14 Jenis Alat)
        $proyektor = Alat::create([
            'id_kategori' => $katMultimedia->id_kategori,
            'kode_alat' => 'ALT-SKL-001',
            'nama_alat' => 'Proyektor InFocus Epson EB-E500 3300 Lumens',
            'stok_total' => 5,
            'stok_tersedia' => 5,
            'denda_per_hari' => 15000.00,
            'kondisi' => 'Baik',
        ]);

        $layar = Alat::create([
            'id_kategori' => $katMultimedia->id_kategori,
            'kode_alat' => 'ALT-SKL-002',
            'nama_alat' => 'Layar Proyektor Tripod Stand 70 Inch',
            'stok_total' => 6,
            'stok_tersedia' => 6,
            'denda_per_hari' => 5000.00,
            'kondisi' => 'Baik',
        ]);

        $presenter = Alat::create([
            'id_kategori' => $katMultimedia->id_kategori,
            'kode_alat' => 'ALT-SKL-003',
            'nama_alat' => 'Wireless Laser Presenter Logitech R400',
            'stok_total' => 10,
            'stok_tersedia' => 10,
            'denda_per_hari' => 3000.00,
            'kondisi' => 'Baik',
        ]);

        $speaker = Alat::create([
            'id_kategori' => $katMultimedia->id_kategori,
            'kode_alat' => 'ALT-SKL-004',
            'nama_alat' => 'Speaker Portable Wireless + Mic Guru',
            'stok_total' => 4,
            'stok_tersedia' => 4,
            'denda_per_hari' => 10000.00,
            'kondisi' => 'Baik',
        ]);

        $basket = Alat::create([
            'id_kategori' => $katOlahraga->id_kategori,
            'kode_alat' => 'ALT-SKL-005',
            'nama_alat' => 'Bola Basket Molten BG3800 Original Perbasi',
            'stok_total' => 12,
            'stok_tersedia' => 12,
            'denda_per_hari' => 5000.00,
            'kondisi' => 'Baik',
        ]);

        $futsal = Alat::create([
            'id_kategori' => $katOlahraga->id_kategori,
            'kode_alat' => 'ALT-SKL-006',
            'nama_alat' => 'Bola Futsal Mikasa FS450B Resmi',
            'stok_total' => 10,
            'stok_tersedia' => 10,
            'denda_per_hari' => 5000.00,
            'kondisi' => 'Baik',
        ]);

        $raket = Alat::create([
            'id_kategori' => $katOlahraga->id_kategori,
            'kode_alat' => 'ALT-SKL-007',
            'nama_alat' => 'Set Raket & Net Bulutangkis Yonex',
            'stok_total' => 8,
            'stok_tersedia' => 8,
            'denda_per_hari' => 5000.00,
            'kondisi' => 'Rusak Ringan',
        ]);

        $stopwatch = Alat::create([
            'id_kategori' => $katOlahraga->id_kategori,
            'kode_alat' => 'ALT-SKL-008',
            'nama_alat' => 'Stopwatch Digital Penjaskes 100-Memory',
            'stok_total' => 8,
            'stok_tersedia' => 8,
            'denda_per_hari' => 3000.00,
            'kondisi' => 'Baik',
        ]);

        $mikroskop = Alat::create([
            'id_kategori' => $katLaboratorium->id_kategori,
            'kode_alat' => 'ALT-SKL-009',
            'nama_alat' => 'Mikroskop Siswa Monokuler XSP-12 Praktikum IPA',
            'stok_total' => 8,
            'stok_tersedia' => 8,
            'denda_per_hari' => 10000.00,
            'kondisi' => 'Baik',
        ]);

        $neraca = Alat::create([
            'id_kategori' => $katLaboratorium->id_kategori,
            'kode_alat' => 'ALT-SKL-010',
            'nama_alat' => 'Neraca Ohaus 3 Lengan Praktikum Fisika',
            'stok_total' => 6,
            'stok_tersedia' => 6,
            'denda_per_hari' => 5000.00,
            'kondisi' => 'Baik',
        ]);

        $anatomi = Alat::create([
            'id_kategori' => $katLaboratorium->id_kategori,
            'kode_alat' => 'ALT-SKL-011',
            'nama_alat' => 'Model Anatomi Rangka Tubuh Manusia',
            'stok_total' => 3,
            'stok_tersedia' => 3,
            'denda_per_hari' => 10000.00,
            'kondisi' => 'Baik',
        ]);

        $megaphone = Alat::create([
            'id_kategori' => $katKesenian->id_kategori,
            'kode_alat' => 'ALT-SKL-012',
            'nama_alat' => 'Megaphone TOA ZR-2015W Upacara Sekolah',
            'stok_total' => 4,
            'stok_tersedia' => 4,
            'denda_per_hari' => 7500.00,
            'kondisi' => 'Baik',
        ]);

        $keyboard = Alat::create([
            'id_kategori' => $katKesenian->id_kategori,
            'kode_alat' => 'ALT-SKL-013',
            'nama_alat' => 'Keyboard Musik Yamaha PSR-F52 Sekolah',
            'stok_total' => 3,
            'stok_tersedia' => 3,
            'denda_per_hari' => 15000.00,
            'kondisi' => 'Baik',
        ]);

        $kabelRoll = Alat::create([
            'id_kategori' => $katKesenian->id_kategori,
            'kode_alat' => 'ALT-SKL-014',
            'nama_alat' => 'Kabel Roll Listrik Sekolah 25 Meter',
            'stok_total' => 7,
            'stok_tersedia' => 7,
            'denda_per_hari' => 5000.00,
            'kondisi' => 'Baik',
        ]);

        LogAktivitas::create([
            'id_user' => $admin->id_user,
            'aksi' => 'Inisialisasi Sistem',
            'deskripsi' => 'Data master pengguna, kategori, dan 14 peralatan sekolah SMK Telekomunikasi DU berhasil dimuat.',
            'waktu' => now()->subDays(20),
        ]);

        // Helper closure untuk membuat transaksi peminjaman yang memicu Trigger MySQL asli
        $buatPinjamanDisetujui = function (
            User $user,
            Alat $alat,
            int $qty,
            string $tglPinjam,
            string $tglRencana,
            string $keperluan
        ) use ($petugas): Peminjaman {
            $pinjam = Peminjaman::create([
                'id_user' => $user->id_user,
                'id_petugas' => null,
                'id_alat' => $alat->id_alat,
                'jumlah_pinjam' => $qty,
                'tgl_pinjam' => $tglPinjam,
                'tgl_rencana_kembali' => $tglRencana,
                'status' => 'Pending',
                'keperluan' => $keperluan,
            ]);

            $pinjam->id_petugas = $petugas->id_user;
            $pinjam->status = 'Disetujui';
            $pinjam->save(); // Memicu trg_after_approve_peminjaman

            return $pinjam;
        };

        // 4. Skenario A: 9 Riwayat Pengembalian Selesai (Beragam Alat, Peminjam, Tepat Waktu & Denda)
        $riwayatSelesai = [
            [
                'user' => $buSiti,
                'alat' => $mikroskop,
                'qty' => 2,
                'pinjam' => today()->subDays(18)->toDateString(),
                'rencana' => today()->subDays(15)->toDateString(),
                'aktual' => today()->subDays(15)->toDateString(),
                'kondisi' => 'Baik',
                'keperluan' => 'Praktikum pengamatan sel tumbuhan kelas X TKJ',
                'catatan' => 'Lensa objektif bersih dan kotak penyimpanan lengkap.',
            ],
            [
                'user' => $pakHendra,
                'alat' => $basket,
                'qty' => 3,
                'pinjam' => today()->subDays(16)->toDateString(),
                'rencana' => today()->subDays(14)->toDateString(),
                'aktual' => today()->subDays(12)->toDateString(), // Terlambat 2 hari -> Rp 30.000
                'kondisi' => 'Baik',
                'keperluan' => 'Materi permainan bola besar kelas XI di lapangan utama',
                'catatan' => 'Terlambat 2 hari karena tersimpan di ruang olahraga, denda Rp 30.000 lunas.',
            ],
            [
                'user' => $rafi,
                'alat' => $speaker,
                'qty' => 1,
                'pinjam' => today()->subDays(13)->toDateString(),
                'rencana' => today()->subDays(11)->toDateString(),
                'aktual' => today()->subDays(10)->toDateString(), // Terlambat 1 hari -> Rp 10.000
                'kondisi' => 'Baik',
                'keperluan' => 'Rapat koordinasi pengurus OSIS di aula sekolah',
                'catatan' => 'Unit speaker, 2 mikrofon wireless, dan kabel pengisi daya lengkap. Denda tunai lunas.',
            ],
            [
                'user' => $nadia,
                'alat' => $raket,
                'qty' => 2,
                'pinjam' => today()->subDays(11)->toDateString(),
                'rencana' => today()->subDays(9)->toDateString(),
                'aktual' => today()->subDays(9)->toDateString(),
                'kondisi' => 'Rusak Ringan',
                'keperluan' => 'Latihan rutin ekstrakurikuler bulutangkis sore',
                'catatan' => 'Senar pada 1 raket agak kendor dan grip aus, tiang net aman.',
            ],
            [
                'user' => $buSiti,
                'alat' => $neraca,
                'qty' => 2,
                'pinjam' => today()->subDays(9)->toDateString(),
                'rencana' => today()->subDays(7)->toDateString(),
                'aktual' => today()->subDays(7)->toDateString(),
                'kondisi' => 'Baik',
                'keperluan' => 'Praktikum pengukuran massa benda fisika dasar',
                'catatan' => 'Kalibrasi tiga lengan presisi dan dikembalikan tepat waktu.',
            ],
            [
                'user' => $bagas,
                'alat' => $keyboard,
                'qty' => 1,
                'pinjam' => today()->subDays(8)->toDateString(),
                'rencana' => today()->subDays(6)->toDateString(),
                'aktual' => today()->subDays(4)->toDateString(), // Terlambat 2 hari -> Rp 30.000
                'kondisi' => 'Baik',
                'keperluan' => 'Latihan pengiring paduan suara upacara bendera',
                'catatan' => 'Adaptor ori, stand partitur, dan tas keyboard lengkap. Denda keterlambatan lunas.',
            ],
            [
                'user' => $ahmad,
                'alat' => $proyektor,
                'qty' => 1,
                'pinjam' => today()->subDays(6)->toDateString(),
                'rencana' => today()->subDays(4)->toDateString(),
                'aktual' => today()->subDays(4)->toDateString(),
                'kondisi' => 'Baik',
                'keperluan' => 'Presentasi sidang proposal proyek UKK Rekayasa Perangkat Lunak',
                'catatan' => 'Kabel HDMI, kabel daya, remote, dan tas proyektor lengkap.',
            ],
            [
                'user' => $pakHendra,
                'alat' => $stopwatch,
                'qty' => 3,
                'pinjam' => today()->subDays(5)->toDateString(),
                'rencana' => today()->subDays(3)->toDateString(),
                'aktual' => today()->subDays(2)->toDateString(), // Terlambat 1 hari -> Rp 9.000
                'kondisi' => 'Baik',
                'keperluan' => 'Pengambilan nilai lari jarak pendek 100 meter kelas X',
                'catatan' => 'Seluruh tombol timer dan tali gantungan berfungsi baik, denda Rp 9.000 dibayar.',
            ],
            [
                'user' => $rafi,
                'alat' => $kabelRoll,
                'qty' => 2,
                'pinjam' => today()->subDays(2)->toDateString(),
                'rencana' => today()->toDateString(),
                'aktual' => today()->toDateString(), // Selesai dikembalikan hari ini
                'kondisi' => 'Baik',
                'keperluan' => 'Instalasi daya stan bazar kewirausahaan siswa',
                'catatan' => 'Gulungan kabel 25 meter rapi dan lampu indikator sakelar menyala normal.',
            ],
        ];

        foreach ($riwayatSelesai as $item) {
            $pinjam = $buatPinjamanDisetujui(
                $item['user'],
                $item['alat'],
                $item['qty'],
                $item['pinjam'],
                $item['rencana'],
                $item['keperluan']
            );

            // Eksekusi Stored Procedure sp_proses_pengembalian agar denda & trigger pengembalian berjalan murni dari SQL
            DB::statement('CALL sp_proses_pengembalian(?, ?, ?, ?)', [
                $pinjam->id_peminjaman,
                $item['aktual'],
                $item['kondisi'],
                $item['catatan'],
            ]);
        }

        // 5. Skenario B: 4 Pinjaman Sedang Berjalan (2 Melewati Batas Waktu / Belum Kembali, 2 Masih Dalam Batas)
        // Overdue #1: Terlambat 3 hari
        $buatPinjamanDisetujui(
            $rafi,
            $megaphone,
            1,
            today()->subDays(6)->toDateString(),
            today()->subDays(3)->toDateString(),
            'Latihan gabungan baris-berbaris Paskibra sekolah'
        );

        // Overdue #2: Terlambat 1 hari
        $buatPinjamanDisetujui(
            $bagas,
            $layar,
            1,
            today()->subDays(4)->toDateString(),
            today()->subDays(1)->toDateString(),
            'Demo aplikasi pameran karya jurusan RPL di ruang serbaguna'
        );

        // Aktif tepat waktu #3: Batas kembali hari ini
        $buatPinjamanDisetujui(
            $nadia,
            $presenter,
            1,
            today()->subDays(2)->toDateString(),
            today()->toDateString(),
            'Presentasi topologi jaringan komputer kelas XI TKJ 1'
        );

        // Aktif tepat waktu #4: Sisa 2 hari (milik akun default 'peminjam')
        $buatPinjamanDisetujui(
            $ahmad,
            $futsal,
            2,
            today()->subDays(1)->toDateString(),
            today()->addDays(2)->toDateString(),
            'Latihan tanding persahabatan futsal antar kelas'
        );

        // 6. Skenario C: 2 Permohonan Baru Menunggu Persetujuan Petugas ('Pending')
        Peminjaman::create([
            'id_user' => $buSiti->id_user,
            'id_petugas' => null,
            'id_alat' => $anatomi->id_alat,
            'jumlah_pinjam' => 1,
            'tgl_pinjam' => today()->toDateString(),
            'tgl_rencana_kembali' => today()->addDays(2)->toDateString(),
            'status' => 'Pending',
            'keperluan' => 'Peraga materi sistem gerak manusia di laboratorium IPA',
        ]);

        Peminjaman::create([
            'id_user' => $ahmad->id_user,
            'id_petugas' => null,
            'id_alat' => $mikroskop->id_alat,
            'jumlah_pinjam' => 2,
            'tgl_pinjam' => today()->toDateString(),
            'tgl_rencana_kembali' => today()->addDays(3)->toDateString(),
            'status' => 'Pending',
            'keperluan' => 'Pengamatan preparat biologi kelompok 3',
        ]);

        // 7. Skenario D: 1 Permohonan Ditolak (riwayat realistis)
        Peminjaman::create([
            'id_user' => $rafi->id_user,
            'id_petugas' => $petugas->id_user,
            'id_alat' => $keyboard->id_alat,
            'jumlah_pinjam' => 1,
            'tgl_pinjam' => today()->subDays(3)->toDateString(),
            'tgl_rencana_kembali' => today()->subDays(1)->toDateString(),
            'status' => 'Ditolak',
            'keperluan' => 'Dipinjam keluar lingkungan sekolah tanpa surat izin pembina.',
        ]);
    }
}
