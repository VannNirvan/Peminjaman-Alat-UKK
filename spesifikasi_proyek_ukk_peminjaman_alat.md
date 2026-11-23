# SYSTEM PROMPT & SPESIFIKASI PROYEK: APLIKASI PEMINJAMAN ALAT (LARAVEL)

> **INSTRUKSI UTAMA UNTUK AI AGENT (ANTIGRAVITY):**
> Bertindaklah sebagai Senior Full-Stack Laravel Developer. Tugas Anda adalah membangun proyek web **Aplikasi Peminjaman Alat** secara lengkap, *production-ready*, dan bebas *bug* berdasarkan dokumen spesifikasi di bawah ini. Proyek ini adalah tugas Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak (Paket 1 - Kode: KM25.4.1.1) yang memiliki syarat penilaian ketat pada pemisahan hak akses (*Multi-Role*), fitur basis data tingkat lanjut (*Trigger, Stored Procedure, Function, Transaction Commit/Rollback*), serta kualitas kode (*Clean Code & Best Practices*).

---

## 1. Tech Stack & Konfigurasi Utama (Wajib)

* **Framework Backend**: Laravel 10 atau Laravel 11 (PHP >= 8.1/8.2).
* **Database**: MySQL / MariaDB (Engine: `InnoDB` untuk mendukung *Foreign Key* & *Transaction*).
* **Frontend / UI**: Blade Templating + Bootstrap 5 atau Tailwind CSS (gunakan desain dashboard modern yang bersih, rapi, responsif, dan profesional).
* **Autentikasi & Otorisasi**: Laravel Session Auth + Custom Middleware (`RoleMiddleware` / `CheckRole`) untuk memproteksi rute berdasarkan 3 level pengguna: `admin`, `petugas`, dan `peminjam`.

---

## 2. Pembagian Hak Akses & Fitur Setiap Role (Detail)

Sistem wajib memiliki fitur **Login & Logout** untuk semua pengguna, serta membatasi akses halaman menggunakan *Middleware* sesuai *role* berikut:

### A. Role: Admin (`role = 'admin'`)
Admin adalah pengelola sistem tertinggi yang mengatur seluruh data master dan memantau log sistem.
1. **Dashboard Admin**: Menampilkan ringkasan kartu statistik (Total User, Total Alat, Peminjaman Aktif, Total Denda) dan tabel aktivitas terbaru.
2. **CRUD User (`/admin/users`)**:
   * Mengelola seluruh akun pengguna (Admin, Petugas, Peminjam).
   * Fitur: Tambah user (password wajib di-*hash* dengan `Hash::make`), lihat daftar user dengan *pagination*, edit data/role user, dan hapus user.
3. **CRUD Kategori (`/admin/kategori`)**:
   * Mengelompokkan jenis alat.
   * Fitur: Tambah kategori, lihat daftar kategori, edit kategori, dan hapus kategori (cegah hapus jika masih ada alat terkait).
4. **CRUD Alat (`/admin/alat`)**:
   * Mengelola inventaris alat beserta stok dan tarif dendanya.
   * Fitur: Tambah alat (`kode_alat`, `nama_alat`, `id_kategori`, `stok_total`, `stok_tersedia`, `denda_per_hari`, `kondisi`), lihat daftar alat, edit alat, dan hapus alat.
5. **CRUD Data Peminjaman (`/admin/peminjaman`)**:
   * Mengelola data transaksi peminjaman secara penuh (termasuk input manual atau koreksi status/data peminjaman).
   * Fitur: Tambah data peminjaman, lihat semua riwayat peminjaman, edit data/status peminjaman, dan hapus data peminjaman.
6. **CRUD Pengembalian (`/admin/pengembalian`)**:
   * Mengelola data transaksi pengembalian alat dan pencatatan denda.
   * Fitur: Tambah pengembalian manual, lihat riwayat pengembalian, edit denda/kondisi pengembalian, dan hapus data pengembalian.
7. **Log Aktivitas (`/admin/logs`)**:
   * Memantau seluruh riwayat aktivitas penting yang terjadi di dalam sistem (*Audit Trail*).
   * Fitur: Menampilkan daftar log secara berurutan (waktu terbaru di atas) dilengkapi *pagination*.

### B. Role: Petugas (`role = 'petugas'`)
Petugas bertanggung jawab atas operasional harian, verifikasi peminjaman, pemantauan pengembalian, dan pelaporan.
1. **Dashboard Petugas**: Menampilkan jumlah pengajuan peminjaman yang menunggu persetujuan (`Pending`) dan daftar barang yang sedang dipinjam.
2. **Menyetujui Peminjaman (`/petugas/persetujuan`)**:
   * Melihat daftar pengajuan peminjaman berstatus `Pending`.
   * Memverifikasi ketersediaan stok, lalu menekan tombol **Setujui** (status berubah menjadi `Disetujui`, `id_petugas` tercatat, dan stok alat otomatis berkurang) atau **Tolak** (status menjadi `Ditolak`).
3. **Memantau Pengembalian (`/petugas/pengembalian`)**:
   * Memonitor alat yang sedang dipinjam (`Disetujui`) atau yang sedang diajukan kembali oleh peminjam.
   * Memproses penyelesaian pengembalian fisik alat: menginput tanggal kembali aktual, memilih kondisi barang saat kembali, dan sistem otomatis menghitung denda keterlambatan serta mengembalikan stok alat.
4. **Mencetak Laporan (`/petugas/laporan`)**:
   * Filter data transaksi peminjaman dan pengembalian berdasarkan rentang tanggal (`tgl_mulai` s/d `tgl_selesai`) dan status.
   * Menyediakan tampilan cetak laporan yang rapi (`@media print` atau cetak PDF) lengkap dengan kop laporan dan tanda tangan petugas.

### C. Role: Peminjam (`role = 'peminjam'`)
Peminjam adalah pengguna akhir yang melihat katalog alat dan melakukan transaksi peminjaman.
1. **Dashboard Peminjam**: Menampilkan ringkasan pinjaman aktif milik user yang sedang login dan riwayat peminjamannya.
2. **Melihat Daftar Alat / Katalog (`/peminjam/alat`)**:
   * Menampilkan daftar alat yang tersedia lengkap dengan fitur pencarian (*search*), filter kategori, informasi `stok_tersedia`, dan tarif `denda_per_hari`.
3. **Mengajukan Peminjaman (`/peminjam/pinjam`)**:
   * Memilih alat (hanya bisa dipinjam jika `stok_tersedia > 0`), mengisi `jumlah_pinjam` (tidak boleh melebihi `stok_tersedia`), `tgl_pinjam`, `tgl_rencana_kembali`, dan `keperluan`.
   * Saat dikirim, data tersimpan dengan status awal `Pending`.
4. **Mengembalikan Alat (`/peminjam/kembali`)**:
   * Melihat daftar alat yang sedang dipinjam (`Disetujui`), melihat informasi jatuh tempo serta estimasi denda jika terlambat, dan menekan tombol konfirmasi pengembalian alat.

---

## 3. Desain Database (ERD & Skema Tabel Laravel Migration)

Buat *Migration* Laravel dan file *dump* `database.sql` dengan struktur tabel berelasi berikut:

1. **`users`**
   * `id_user` (BIGINT UNSIGNED, PK, Auto Increment)
   * `nama_lengkap` (VARCHAR 100)
   * `username` (VARCHAR 50, UNIQUE)
   * `password` (VARCHAR 255)
   * `role` (ENUM: `'admin'`, `'petugas'`, `'peminjam'`)
   * `timestamps`

2. **`kategori`**
   * `id_kategori` (BIGINT UNSIGNED, PK, Auto Increment)
   * `nama_kategori` (VARCHAR 100)
   * `deskripsi` (TEXT, Nullable)
   * `timestamps`

3. **`alat`**
   * `id_alat` (BIGINT UNSIGNED, PK, Auto Increment)
   * `id_kategori` (BIGINT UNSIGNED, FK -> `kategori.id_kategori` ON DELETE RESTRICT)
   * `kode_alat` (VARCHAR 30, UNIQUE)
   * `nama_alat` (VARCHAR 150)
   * `stok_total` (INT)
   * `stok_tersedia` (INT)
   * `denda_per_hari` (DECIMAL(10,2), Default 0)
   * `kondisi` (ENUM: `'Baik'`, `'Rusak Ringan'`, `'Rusak Berat'`)
   * `timestamps`

4. **`peminjaman`**
   * `id_peminjaman` (BIGINT UNSIGNED, PK, Auto Increment)
   * `id_user` (BIGINT UNSIGNED, FK -> `users.id_user` [Peminjam])
   * `id_petugas` (BIGINT UNSIGNED, Nullable, FK -> `users.id_user` [Petugas Penyetuju])
   * `id_alat` (BIGINT UNSIGNED, FK -> `alat.id_alat`)
   * `jumlah_pinjam` (INT)
   * `tgl_pinjam` (DATE)
   * `tgl_rencana_kembali` (DATE)
   * `status` (ENUM: `'Pending'`, `'Disetujui'`, `'Ditolak'`, `'Dikembalikan'`)
   * `keperluan` (TEXT, Nullable)
   * `timestamps`

5. **`pengembalian`**
   * `id_pengembalian` (BIGINT UNSIGNED, PK, Auto Increment)
   * `id_peminjaman` (BIGINT UNSIGNED, UNIQUE, FK -> `peminjaman.id_peminjaman` ON DELETE CASCADE)
   * `tgl_kembali_aktual` (DATE)
   * `terlambat_hari` (INT, Default 0)
   * `total_denda` (DECIMAL(10,2), Default 0)
   * `kondisi_kembali` (ENUM: `'Baik'`, `'Rusak Ringan'`, `'Rusak Berat'`)
   * `catatan` (TEXT, Nullable)
   * `timestamps`

6. **`log_aktivitas`**
   * `id_log` (BIGINT UNSIGNED, PK, Auto Increment)
   * `id_user` (BIGINT UNSIGNED, Nullable, FK -> `users.id_user` ON DELETE SET NULL)
   * `aksi` (VARCHAR 100)
   * `deskripsi` (TEXT)
   * `waktu` (TIMESTAMP, Default CURRENT_TIMESTAMP)

---

## 4. Fitur Database Lanjutan (WAJIB DIIMPLEMENTASIKAN)

Soal UKK mewajibkan penggunaan **Function**, **Trigger**, **Stored Procedure**, serta **Commit & Rollback**. Implementasikan kode SQL berikut ke dalam *Migration* (`DB::unprepared(...)`) DAN sertakan di dalam file `database.sql`:

### A. Database Function (`fn_hitung_denda`)
Digunakan untuk menghitung total denda keterlambatan secara otomatis:
* Rumus: Jika $\text{tgl\_aktual} > \text{tgl\_rencana}$, maka $\text{Selisih Hari} = \text{DATEDIFF}(\text{tgl\_aktual}, \text{tgl\_rencana})$, dan $\text{Total Denda} = \text{Selisih Hari} \times \text{denda\_per\_hari} \times \text{jumlah\_pinjam}$. Jika tidak terlambat, nilai denda $= 0$.

```sql
CREATE FUNCTION fn_hitung_denda(
    p_tgl_rencana DATE,
    p_tgl_aktual DATE,
    p_denda_per_hari DECIMAL(10,2),
    p_jumlah_pinjam INT
) RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
    DECLARE v_selisih INT DEFAULT 0;
    DECLARE v_total_denda DECIMAL(10,2) DEFAULT 0.00;
    
    SET v_selisih = DATEDIFF(p_tgl_aktual, p_tgl_rencana);
    IF v_selisih > 0 THEN
        SET v_total_denda = v_selisih * p_denda_per_hari * p_jumlah_pinjam;
    END IF;
    
    RETURN v_total_denda;
END;
```

### B. Database Triggers (`Trigger`)
1. **`trg_after_approve_peminjaman` (`AFTER UPDATE` pada tabel `peminjaman`)**:
   * Ketika status berubah dari `'Pending'` menjadi `'Disetujui'`, otomatis kurangi `stok_tersedia` pada tabel `alat` sebanyak `NEW.jumlah_pinjam`, lalu tambahkan baris baru ke tabel `log_aktivitas`.
2. **`trg_after_insert_pengembalian` (`AFTER INSERT` pada tabel `pengembalian`)**:
   * Ketika data pengembalian masuk, otomatis ubah `status` di tabel `peminjaman` menjadi `'Dikembalikan'`, tambahkan kembali `stok_tersedia` pada tabel `alat` sebanyak `jumlah_pinjam`, dan catat ke tabel `log_aktivitas`.

### C. Stored Procedure (`sp_proses_pengembalian`)
Digunakan oleh Controller saat memproses pengembalian barang:
* Menerima parameter `p_id_peminjaman`, `p_tgl_aktual`, `p_kondisi_kembali`, dan `p_catatan`.
* Mengambil `tgl_rencana_kembali`, `jumlah_pinjam`, dan `denda_per_hari` dari tabel terkait.
* Menghitung keterlambatan hari dan memanggil `fn_hitung_denda(...)`.
* Menyimpan (`INSERT`) hasilnya ke tabel `pengembalian`.

### D. Database Transaction (`COMMIT` & `ROLLBACK`)
Di dalam *Controller* Laravel (khususnya pada proses persetujuan peminjaman dan pengembalian alat), **wajib** membungkus operasi database menggunakan transaksi:
```php
DB::beginTransaction();
try {
    // Validasi stok & eksekusi query / Stored Procedure
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    // Kembalikan pesan error
}
```

---

## 5. Standar Kualitas Kode (Coding Guidelines & Best Practices)

1. **Efisiensi Query (Cegah N+1 Problem)**:
   * Wajib menggunakan *Eager Loading* (`with(['user', 'alat.kategori', 'petugas'])`) saat mengambil daftar peminjaman dan pengembalian.
2. **Hindari Looping yang Tidak Perlu**:
   * Gunakan operasi agregasi SQL (`SUM`, `COUNT`) atau *Database Function* untuk perhitungan statistik dan denda, jangan menghitung manual menggunakan `foreach` di PHP.
3. **Gunakan Limit / Pagination**:
   * Setiap tabel daftar data (User, Alat, Peminjaman, Pengembalian, Log Aktivitas) wajib menggunakan `->paginate(10)` agar halaman memuat dengan cepat pada data berukuran besar.
4. **Dokumentasi Fungsi/Method (IPO DocBlock)**:
   * Setiap *method* di dalam *Controller* wajib dilengkapi komentar *DocBlock* yang menjelaskan **Input, Proses, dan Output (IPO)** untuk memenuhi syarat penilaian dokumentasi modul.

---

## 6. Skenario Data Awal (Database Seeder)

Buat `DatabaseSeeder.php` agar aplikasi bisa langsung diuji coba setelah instalasi:
1. **3 Akun User Default**:
   * Admin: `username = admin`, `password = password123`, `role = admin`
   * Petugas: `username = petugas`, `password = password123`, `role = petugas`
   * Peminjam: `username = peminjam`, `password = password123`, `role = peminjam`
2. **Data Master Kategori & Alat**:
   * Minimal 3 kategori (misal: *Kamera & Multimedia*, *Perkakas Jaringan*, *Perangkat Presentasi*).
   * Minimal 5 alat dengan stok dan tarif denda harian yang bervariasi (misal: Rp 10.000/hari).

---

## 7. Deliverables Tambahan yang Harus Dibuat di Proyek

Selain *source code* aplikasi Laravel lengkap, buatkan juga file pendukung berikut di *root* folder proyek untuk dikumpulkan ke penguji UKK:
1. **`database.sql`**: File *dump* SQL murni yang berisi seluruh perintah `CREATE TABLE`, `ALTER TABLE` (relasi FK), `CREATE FUNCTION`, `CREATE TRIGGER`, `CREATE PROCEDURE`, dan `INSERT` data awal.
2. **`DOKUMENTASI_TEKNIS.md`**: Berisi:
   * Diagram ERD (dalam format *Mermaid.js* / teks terstruktur).
   * *Flowchart* & *Pseudocode* untuk: (a) Proses Login, (b) Proses Peminjaman Alat, dan (c) Proses Pengembalian Alat & Perhitungan Denda.
   * Daftar dokumentasi Modul (Input, Proses, Output) dari setiap *Controller*.
   * Tabel Skenario Pengujian (*Test Case*) untuk 5 skenario wajib: Login User, Tambah Alat, Pinjam Alat, Kembalikan Alat dengan Denda, dan Cek Privilege User.
   * Laporan Evaluasi Singkat (Fitur yang berjalan baik, Penanganan Bug/Debugging, dan Rencana Pengembangan).