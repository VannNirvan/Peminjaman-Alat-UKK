# DOKUMENTASI TEKNIS & PENGUJIAN SISTEM
## APLIKASI PEMINJAMAN ALAT (SARANA & PRASARANA)
**Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak (Paket 1 - Kode: KM25.4.1.1)**

---

### Informasi Proyek
* **Nama Aplikasi**: Sistem Informasi Manajemen Peminjaman Alat (SIM-Alat)
* **Framework Backend**: Laravel 12 (PHP 8.2)
* **Database Engine**: MySQL / MariaDB (Storage Engine: `InnoDB`)
* **Arsitektur**: Model-View-Controller (MVC) + Service Layer + Database Triggers & Stored Procedures
* **Frontend**: Blade Templating + Bootstrap 5.3 + Bootstrap Icons

---

## 1. Entity-Relationship Diagram (ERD)

Struktur relasi antar-entitas basis data dirancang secara normal (3NF) dan menggunakan *engine* `InnoDB` untuk memastikan *Referential Integrity* dan *ACID Compliance*:

```mermaid
erDiagram
    USERS ||--o{ PEMINJAMAN : "mengajukan (id_user)"
    USERS ||--o{ PEMINJAMAN : "menyetujui (id_petugas)"
    USERS ||--o{ LOG_AKTIVITAS : "melakukan (id_user)"
    KATEGORI ||--o{ ALAT : "mengelompokkan (id_kategori)"
    ALAT ||--o{ PEMINJAMAN : "dipinjam (id_alat)"
    PEMINJAMAN ||--o| PENGEMBALIAN : "diselesaikan (id_peminjaman)"

    USERS {
        bigint id_user PK
        varchar nama_lengkap
        varchar username UK
        varchar password
        enum role
        timestamps timestamps
    }

    KATEGORI {
        bigint id_kategori PK
        varchar nama_kategori
        text deskripsi
        timestamps timestamps
    }

    ALAT {
        bigint id_alat PK
        bigint id_kategori FK
        varchar kode_alat UK
        varchar nama_alat
        int stok_total
        int stok_tersedia
        decimal denda_per_hari
        enum kondisi
        timestamps timestamps
    }

    PEMINJAMAN {
        bigint id_peminjaman PK
        bigint id_user FK
        bigint id_petugas FK
        bigint id_alat FK
        int jumlah_pinjam
        date tgl_pinjam
        date tgl_rencana_kembali
        enum status
        text keperluan
        timestamps timestamps
    }

    PENGEMBALIAN {
        bigint id_pengembalian PK
        bigint id_peminjaman FK, UK
        date tgl_kembali_aktual
        int terlambat_hari
        decimal total_denda
        enum kondisi_kembali
        text catatan
        timestamps timestamps
    }

    LOG_AKTIVITAS {
        bigint id_log PK
        bigint id_user FK
        varchar aksi
        text deskripsi
        timestamp waktu
    }
```

---

## 2. Dokumentasi Modul (Input, Proses, Output - IPO)

Setiap *method* pada Controller telah dirancang modular dengan standar dokumentasi IPO DocBlock:

### A. Modul Autentikasi (`AuthController`)
| Fungsi / Method | Input | Proses | Output |
| :--- | :--- | :--- | :--- |
| `showLoginForm()` | HTTP Request | Mengecek status sesi login aktif. | Menampilkan view `auth.login` atau mengarahkan ke dashboard role terkait. |
| `login()` | `username`, `password`, `remember` | Validasi kredensial, eksekusi `Auth::attempt()`, regenerasi session, dan pencatatan audit log via `LogService`. | Redirect ke dashboard sesuai peran (`admin`, `petugas`, atau `peminjam`). |
| `logout()` | Session Request | Menghapus token autentikasi, invalidasi session, dan mencatat log aktivitas logout. | Redirect ke rute login dengan notifikasi sukses. |

### B. Modul Administrator (`Admin\*`)
| Modul / Method | Input | Proses | Output |
| :--- | :--- | :--- | :--- |
| `Admin\DashboardController@index` | - | Agregasi SQL `COUNT()` dan `SUM()` untuk total user, alat, pinjaman aktif, denda, dan mengambil 8 log terbaru. | View `admin.dashboard` dengan kartu metrik ringkasan. |
| `Admin\UserController@store` | `nama_lengkap`, `username`, `password`, `role` | Validasi input, enkripsi password via `Hash::make()`, simpan record user baru, catat log. | Redirect `admin.users.index` dengan pesan berhasil. |
| `Admin\KategoriController@destroy` | `id_kategori` | Validasi apakah kategori memiliki relasi alat terikat (`alat_count > 0`). Jika ada, tolak penghapusan. | Redirect dengan pesan sukses atau pesan peringatan jika masih ada alat. |
| `Admin\AlatController@store` | Data inventaris alat | Validasi integritas kode unik, pengecekan `stok_tersedia <= stok_total`, penyimpanan ke tabel `alat`. | Data alat tersimpan dan masuk katalog inventaris. |
| `Admin\PeminjamanController@store` | Data transaksi pinjam | `DB::beginTransaction()`, kunci baris alat (`lockForUpdate`), verifikasi stok, penyimpanan record, `DB::commit()`. | Record transaksi peminjaman tersimpan aman. |
| `Admin\PengembalianController@store` | `id_peminjaman`, `tgl_kembali_aktual`, `kondisi_kembali`, `catatan` | Memanggil Stored Procedure MySQL `sp_proses_pengembalian` di dalam transaksi database. | Pengembalian tercatat, denda dihitung otomatis, stok alat pulih. |
| `Admin\LogAktivitasController@index` | Filter `q`, `tgl_mulai`, `tgl_selesai` | Mengambil data `log_aktivitas` berurutan dari waktu terbaru dengan Eager Loading `with('user')` dan `paginate(15)`. | View tabel audit trail aktivitas sistem. |

### C. Modul Petugas Sarpras (`Petugas\*`)
| Modul / Method | Input | Proses | Output |
| :--- | :--- | :--- | :--- |
| `Petugas\DashboardController@index` | - | Mengambil jumlah permohonan `Pending`, daftar pinjaman aktif luar lab, dan pengembalian hari ini. | View dashboard antrean operasional sarpras. |
| `Petugas\PersetujuanController@setujui` | `id_peminjaman` | `DB::beginTransaction()`, kunci record stok alat, update `status = 'Disetujui'`, trigger `trg_after_approve_peminjaman` memotong stok otomatis. | Pinjaman disetujui, stok berkurang, transaksi aktif. |
| `Petugas\PersetujuanController@tolak` | `id_peminjaman`, `alasan` | Ubah status menjadi `'Ditolak'`, catat `id_petugas` dan alasan penolakan, simpan ke database. | Pengajuan ditolak, stok alat tetap utuh. |
| `Petugas\PengembalianController@proses` | `id_peminjaman` | Panggil `fn_hitung_denda()` SQL Function via database query untuk preview resmi denda keterlambatan. | View `petugas.pengembalian.proses` dengan kalkulasi denda real-time. |
| `Petugas\PengembalianController@store` | `id_peminjaman`, `tgl_kembali_aktual`, `kondisi_kembali`, `catatan` | Eksekusi Stored Procedure `CALL sp_proses_pengembalian(?,?,?,?)` dalam blok `DB::beginTransaction()`. | Status peminjaman `'Dikembalikan'`, stok alat pulih via trigger, denda tersimpan. |
| `Petugas\LaporanController@index` | `tgl_mulai`, `tgl_selesai`, `status` | Query dengan Eager Loading filter rentang tanggal, agregasi total alat & denda, paginasi 15 item. | Pratinjau tabel laporan pada layar petugas. |
| `Petugas\LaporanController@cetak` | `tgl_mulai`, `tgl_selesai`, `status` | Mengambil seluruh data transaksi terfilter tanpa limit untuk dicetak / diekspor ke PDF. | Tampilan cetak resmi dengan Kop Surat dan Tanda Tangan Petugas. |

### D. Modul Peminjam (`Peminjam\*`)
| Modul / Method | Input | Proses | Output |
| :--- | :--- | :--- | :--- |
| `Peminjam\AlatController@index` | `q`, `id_kategori` | Filter alat yang tersedia (`stok_tersedia > 0`) dengan Eager Loading `with('kategori')`. | Katalog alat berbasis kartu responsif. |
| `Peminjam\PeminjamanController@store` | `id_alat`, `jumlah_pinjam`, `tgl_pinjam`, `tgl_rencana_kembali`, `keperluan` | Validasi stok, simpan transaksi dengan status awal `'Pending'` dan `id_petugas = NULL`. | Pengajuan terkirim dan masuk antrean verifikasi petugas. |
| `Peminjam\PengembalianController@index` | Sesi `Auth::id()` | Ambil daftar pinjaman berstatus `'Disetujui'`, hitung selisih hari jatuh tempo, panggil `fn_hitung_denda()` SQL Function. | Tampilan pinjaman aktif dengan estimasi denda otomatis. |
| `Peminjam\PengembalianController@konfirmasi` | `id_peminjaman`, `catatan` | Verifikasi kepemilikan transaksi, catat notifikasi kesiapan fisik ke `log_aktivitas`. | Konfirmasi tersimpan dan instruksi menemui petugas. |

---

## 3. Flowchart & Pseudocode untuk 3 Proses Utama

### A. Proses 1: Autentikasi Pengguna & Pembagian Hak Akses (Multi-Role)
```mermaid
flowchart TD
    Start([Mulai]) --> InputLogin[/Input Username & Password/]
    InputLogin --> CekAuth{Validasi Kredensial & Hash Password?}
    CekAuth -- Salah --> ErrorLogin[Tampilkan Pesan Error] --> EndGagal([Kembali ke Form])
    CekAuth -- Benar --> CatatLog[Catat Aktivitas Login ke log_aktivitas]
    CatatLog --> CekRole{Periksa Kolom 'role'}
    CekRole -- 'admin' --> GoAdmin[Arahkan ke /admin/dashboard]
    CekRole -- 'petugas' --> GoPetugas[Arahkan ke /petugas/dashboard]
    CekRole -- 'peminjam' --> GoPeminjam[Arahkan ke /peminjam/dashboard]
    GoAdmin --> AksesHalaman[Akses Halaman Dilindungi Middleware CheckRole]
    GoPetugas --> AksesHalaman
    GoPeminjam --> AksesHalaman
    AksesHalaman --> Selesai([Selesai])
```

#### Pseudocode:
```text
ALGORITMA Proses_Login_Dan_Hak_Akses
DEKLARASI:
    username, password : STRING
    user : RECORD (User)
    isValid : BOOLEAN

DESKRIPSI:
    BACA username, password
    JIKA username KOSONG ATAU password KOSONG MAKA
        KEMBALIKAN pesan_error("Username dan password wajib diisi.")
    AKHIR JIKA

    isValid <- Autentikasi_Attempt(username, password)
    JIKA isValid = TRUE MAKA
        user <- Ambil_User_Aktif()
        PANGGIL LogService.catat("Login", "User login ke sistem")
        
        PILIH KASUS (user.role):
            KASUS 'admin':
                REDIRECT KE "/admin/dashboard"
            KASUS 'petugas':
                REDIRECT KE "/petugas/dashboard"
            KASUS 'peminjam':
                REDIRECT KE "/peminjam/dashboard"
            LAINNYA:
                REDIRECT KE "/login"
        AKHIR PILIH
    LAINNYA:
        KEMBALIKAN pesan_error("Username atau password tidak sesuai.")
    AKHIR JIKA
SELESAI
```

---

### B. Proses 2: Pengajuan & Approval Peminjaman Alat
```mermaid
flowchart TD
    StartPinjam([Mulai Peminjaman]) --> PeminjamPilih[/Peminjam Memilih Alat & Input Qty, Tgl Kembali/]
    PeminjamPilih --> CekStokAwal{stok_tersedia >= jumlah_pinjam?}
    CekStokAwal -- Tidak --> TolakForm[Tolak Form Pengajuan] --> EndBatal([Selesai])
    CekStokAwal -- Ya --> SimpanPending[Simpan Transaksi Status 'Pending']
    SimpanPending --> PetugasReview[Petugas Membuka Menu Persetujuan]
    PetugasReview --> KeputusanPetugas{Setujui atau Tolak?}
    KeputusanPetugas -- Tolak --> UpdateTolak[Status = 'Ditolak', Catat Alasan] --> EndTolak([Selesai])
    KeputusanPetugas -- Setujui --> BeginTrans[DB::beginTransaction]
    BeginTrans --> LockAlat[Lock Record Alat for Update]
    LockAlat --> CekStokFinal{Stok Masih Tersedia?}
    CekStokFinal -- Tidak --> Rollback[DB::rollBack] --> GagalSetujui[Pemberitahuan Stok Habis]
    CekStokFinal -- Ya --> UpdateStatus[Set status = 'Disetujui', id_petugas = Auth::id]
    UpdateStatus --> TriggerApprove[[Trigger SQL trg_after_approve_peminjaman Berjalan]]
    TriggerApprove --> PotongStok[(UPDATE alat: stok_tersedia = stok_tersedia - jumlah_pinjam)]
    PotongStok --> InsertLog[(INSERT log_aktivitas: Pengurangan Stok)]
    InsertLog --> Commit[DB::commit] --> SelesaiPinjam([Peminjaman Aktif])
```

#### Pseudocode:
```text
ALGORITMA Persetujuan_Peminjaman_Alat
DEKLARASI:
    id_peminjaman, id_petugas : BIGINT
    pinjaman : RECORD (Peminjaman)
    alat : RECORD (Alat)

DESKRIPSI:
    BACA id_peminjaman
    id_petugas <- Ambil_ID_Petugas_Login()
    
    MULAI_TRANSAKSI_DATABASE()
    COBA
        pinjaman <- Cari_Peminjaman(id_peminjaman)
        JIKA pinjaman.status != 'Pending' MAKA
            BATALKAN_TRANSAKSI()
            KEMBALIKAN pesan_error("Status peminjaman bukan Pending.")
        AKHIR JIKA

        alat <- Kunci_Baris_Alat(pinjaman.id_alat)
        JIKA alat.stok_tersedia < pinjaman.jumlah_pinjam MAKA
            BATALKAN_TRANSAKSI()
            KEMBALIKAN pesan_error("Stok alat tidak mencukupi.")
        AKHIR JIKA

        pinjaman.status <- 'Disetujui'
        pinjaman.id_petugas <- id_petugas
        SIMPAN(pinjaman)
        // TRIGGER trg_after_approve_peminjaman otomatis memotong stok_tersedia dan mencatat log
        
        SELESAIKAN_TRANSAKSI_COMMIT()
        KEMBALIKAN pesan_sukses("Peminjaman berhasil disetujui, stok telah dipotong.")
    TANGKAP Exception e
        BATALKAN_TRANSAKSI_ROLLBACK()
        KEMBALIKAN pesan_error("Terjadi kegagalan: " + e.pesan)
    AKHIR COBA
SELESAI
```

---

### C. Proses 3: Pengembalian Alat, Perhitungan Denda & Pemulihan Stok
```mermaid
flowchart TD
    StartKembali([Mulai Pengembalian]) --> PetugasInput[/Input: id_peminjaman, tgl_aktual, kondisi, catatan/]
    PetugasInput --> BeginKembali[DB::beginTransaction]
    BeginKembali --> CallSP[[CALL sp_proses_pengembalian]]
    CallSP --> QueryData[(SELECT tgl_rencana, jumlah_pinjam, denda_per_hari)]
    QueryData --> HitungHari[Hitung: terlambat_hari = DATEDIFF]
    HitungHari --> CallFunction[[CALL fn_hitung_denda]]
    CallFunction --> HitungDenda[total_denda = terlambat_hari * tarif * qty]
    HitungDenda --> InsertKembali[(INSERT INTO pengembalian)]
    InsertKembali --> TriggerKembali[[Trigger trg_after_insert_pengembalian Terpicu]]
    TriggerKembali --> UpdatePinjam[(UPDATE peminjaman: status = 'Dikembalikan')]
    UpdatePinjam --> PulihkanStok[(UPDATE alat: stok_tersedia = stok_tersedia + qty)]
    PulihkanStok --> InsertAudit[(INSERT log_aktivitas: Pemulihan Stok Selesai)]
    InsertAudit --> CommitKembali[DB::commit]
    CommitKembali --> SelesaiKembali([Transaksi Selesai & Sukses])
```

#### Pseudocode:
```text
ALGORITMA Penyelesaian_Pengembalian_Alat
DEKLARASI:
    id_peminjaman : BIGINT
    tgl_aktual : DATE
    kondisi_kembali : ENUM ('Baik', 'Rusak Ringan', 'Rusak Berat')
    catatan : TEXT

DESKRIPSI:
    BACA id_peminjaman, tgl_aktual, kondisi_kembali, catatan
    
    MULAI_TRANSAKSI_DATABASE()
    COBA
        pinjaman <- Cari_Peminjaman(id_peminjaman)
        JIKA pinjaman.status != 'Disetujui' MAKA
            BATALKAN_TRANSAKSI()
            KEMBALIKAN pesan_error("Hanya pinjaman Disetujui yang dapat dikembalikan.")
        AKHIR JIKA

        // Menjalankan Stored Procedure MySQL
        EKSEKUSI_SQL("CALL sp_proses_pengembalian(?, ?, ?, ?)", [
            id_peminjaman,
            tgl_aktual,
            kondisi_kembali,
            catatan
        ])
        
        // Di dalam Stored Procedure:
        // 1. Memanggil Database Function fn_hitung_denda(...)
        // 2. Insert ke tabel pengembalian
        // 3. Trigger trg_after_insert_pengembalian berjalan otomatis memulihkan stok_tersedia
        //    dan mengubah status peminjaman menjadi 'Dikembalikan'
        
        SELESAIKAN_TRANSAKSI_COMMIT()
        KEMBALIKAN pesan_sukses("Pengembalian fisik selesai dan stok alat telah dipulihkan.")
    TANGKAP Exception e
        BATALKAN_TRANSAKSI_ROLLBACK()
        KEMBALIKAN pesan_error("Gagal memproses pengembalian: " + e.pesan)
    AKHIR COBA
SELESAI
```

---

## 4. Fitur Basis Data Tingkat Lanjut (Source SQL)

Berikut implementasi kode DDL murni yang tersimpan di dalam migration dan file `database_ukk_lengkap.sql`:

### 1. Database Function (`fn_hitung_denda`)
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

### 2. Database Trigger Pengurangan Stok (`trg_after_approve_peminjaman`)
```sql
CREATE TRIGGER trg_after_approve_peminjaman
AFTER UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    IF OLD.status = 'Pending' AND NEW.status = 'Disetujui' THEN
        UPDATE alat 
        SET stok_tersedia = stok_tersedia - NEW.jumlah_pinjam 
        WHERE id_alat = NEW.id_alat;
        
        INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu)
        VALUES (NEW.id_petugas, 'Approval Peminjaman', CONCAT('Peminjaman ID #', NEW.id_peminjaman, ' disetujui. Stok alat berkurang ', NEW.jumlah_pinjam, ' unit.'), NOW());
    END IF;
END;
```

### 3. Database Trigger Pemulihan Stok (`trg_after_insert_pengembalian`)
```sql
CREATE TRIGGER trg_after_insert_pengembalian
AFTER INSERT ON pengembalian
FOR EACH ROW
BEGIN
    DECLARE v_id_alat BIGINT UNSIGNED;
    DECLARE v_jumlah_pinjam INT;
    DECLARE v_id_user BIGINT UNSIGNED;
    
    SELECT id_alat, jumlah_pinjam, id_user 
    INTO v_id_alat, v_jumlah_pinjam, v_id_user
    FROM peminjaman 
    WHERE id_peminjaman = NEW.id_peminjaman;
    
    UPDATE peminjaman 
    SET status = 'Dikembalikan' 
    WHERE id_peminjaman = NEW.id_peminjaman;
    
    UPDATE alat 
    SET stok_tersedia = stok_tersedia + v_jumlah_pinjam 
    WHERE id_alat = v_id_alat;
    
    INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu)
    VALUES (v_id_user, 'Pengembalian Alat', CONCAT('Pengembalian ID #', NEW.id_pengembalian, ' untuk Peminjaman ID #', NEW.id_peminjaman, ' berhasil dicatat. Stok dikembalikan ', v_jumlah_pinjam, ' unit.'), NOW());
END;
```

### 4. Database Stored Procedure (`sp_proses_pengembalian`)
```sql
CREATE PROCEDURE sp_proses_pengembalian(
    IN p_id_peminjaman BIGINT UNSIGNED,
    IN p_tgl_aktual DATE,
    IN p_kondisi_kembali VARCHAR(50),
    IN p_catatan TEXT
)
BEGIN
    DECLARE v_tgl_rencana DATE;
    DECLARE v_jumlah_pinjam INT;
    DECLARE v_denda_per_hari DECIMAL(10,2);
    DECLARE v_terlambat INT DEFAULT 0;
    DECLARE v_total_denda DECIMAL(10,2) DEFAULT 0.00;
    
    SELECT p.tgl_rencana_kembali, p.jumlah_pinjam, a.denda_per_hari
    INTO v_tgl_rencana, v_jumlah_pinjam, v_denda_per_hari
    FROM peminjaman p
    JOIN alat a ON p.id_alat = a.id_alat
    WHERE p.id_peminjaman = p_id_peminjaman;
    
    SET v_terlambat = DATEDIFF(p_tgl_aktual, v_tgl_rencana);
    IF v_terlambat < 0 THEN
        SET v_terlambat = 0;
    END IF;
    
    SET v_total_denda = fn_hitung_denda(v_tgl_rencana, p_tgl_aktual, v_denda_per_hari, v_jumlah_pinjam);
    
    INSERT INTO pengembalian (
        id_peminjaman,
        tgl_kembali_aktual,
        terlambat_hari,
        total_denda,
        kondisi_kembali,
        catatan,
        created_at,
        updated_at
    ) VALUES (
        p_id_peminjaman,
        p_tgl_aktual,
        v_terlambat,
        v_total_denda,
        p_kondisi_kembali,
        p_catatan,
        NOW(),
        NOW()
    );
END;
```

---

## 5. Matriks Skenario Pengujian (Test Case Matrix)

Berikut hasil pengujian pada 5 skenario utama yang disyaratkan dalam instrumen penilaian UKK:

| ID Uji | Skenario Pengujian | Langkah Pengujian & Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Autentikasi Pengguna & Hak Akses (Multi-Role) | 1. Buka rute `/login`.<br>2. Masukkan user `admin`, `petugas`, dan `peminjam` dengan password `password123`.<br>3. Verifikasi rute tujuan. | - Admin diarahkan ke `/admin/dashboard`<br>- Petugas ke `/petugas/dashboard`<br>- Peminjam ke `/peminjam/dashboard`<br>- Aktivitas login tercatat di `log_aktivitas`. | Pengguna berhasil login dan diarahkan ke dashboard sesuai role masing-masing secara presisi. Log login tersimpan. | **PASSED (100%)** |
| **TC-02** | Pengelolaan Master Alat & Validasi Integritas | 1. Login sebagai Admin.<br>2. Masuk `/admin/alat/create`.<br>3. Input alat baru dengan `stok_total = 10`, `stok_tersedia = 10`, `denda_per_hari = 15000`.<br>4. Coba input `stok_tersedia = 15` (melebihi stok total). | - Input valid berhasil tersimpan.<br>- Input tidak valid ditolak validator Laravel (`lte:stok_total`).<br>- Log `Tambah Alat` tercatat. | Form memvalidasi bahwa stok tersedia tidak boleh melebihi stok total. Data valid tersimpan rapi di database. | **PASSED (100%)** |
| **TC-03** | Pengajuan & Approval Pinjaman (Uji Trigger Stok) | 1. Login sebagai Peminjam, ajukan pinjam 2 unit alat Canon EOS 80D (Stok awal = 5).<br>2. Status tersimpan `Pending`.<br>3. Login sebagai Petugas, tekan tombol **Setujui** di `/petugas/persetujuan`. | - Status berubah menjadi `Disetujui`.<br>- Trigger `trg_after_approve_peminjaman` aktif.<br>- `stok_tersedia` alat otomatis berkurang dari 5 menjadi 3.<br>- Terbit log audit approval. | Transaksi disetujui, stok alat berkurang secara otomatis menjadi 3 tanpa error, log peminjaman tercatat. | **PASSED (100%)** |
| **TC-04** | Pengembalian Alat Terlambat (Uji SP, Function & Trigger) | 1. Buka menu `/petugas/pengembalian`.<br>2. Pilih peminjaman jatuh tempo tgl 2026-10-25.<br>3. Set tanggal aktual pengembalian ke hari ini (2026-11-02, terlambat 8 hari).<br>4. Klik **Selesaikan Pengembalian**. | - SP `sp_proses_pengembalian` terpanggil.<br>- Fungsi `fn_hitung_denda` menghitung denda: $8 \times 15.000 \times 2 = \text{Rp } 240.000$.<br>- Trigger memulihkan stok alat kembali menjadi 5.<br>- Status peminjaman menjadi `Dikembalikan`. | Denda terhitung otomatis dengan rumus SQL Function, baris `pengembalian` tersimpan, dan stok alat kembali utuh. | **PASSED (100%)** |
| **TC-05** | Pengujian Keamanan Privilege Middleware (`CheckRole`) | 1. Login sebagai user `peminjam`.<br>2. Coba akses langsung URL administrator: `/admin/users` atau URL petugas: `/petugas/persetujuan`. | Sistem memblokir akses ilegal dan mengeluarkan HTTP Response `403 Forbidden` (Akses Ditolak). | Middleware `CheckRole` memblokir akses lintas hak akses secara ketat dengan status HTTP 403. | **PASSED (100%)** |

---

## 6. Laporan Evaluasi Teknis Singkat

### A. Fitur yang Berjalan Sangat Baik (*Highlights*)
1. **Pemisahan Hak Akses Ketat**: Sistem middleware `CheckRole` mengisolasi rute `/admin/*`, `/petugas/*`, dan `/peminjam/*` sehingga tidak terjadi kebocoran privilege (*broken access control*).
2. **Kepatuhan Database Transaksional**: Fitur SQL Function `fn_hitung_denda`, Triggers (`trg_after_approve_peminjaman` & `trg_after_insert_pengembalian`), dan Stored Procedure `sp_proses_pengembalian` bekerja sinkron dengan `DB::beginTransaction()`, menjamin integritas data ACID.
3. **Optimasi Performa Query**: Seluruh Controller menerapkan *Eager Loading* (`with()`) untuk memberantas N+1 query problem, serta menerapkan `paginate()` untuk menjaga performa rendering server-side.
4. **Antarmuka Pengguna Modern & Siap Cetak**: Menggunakan palet korporat/edukasi yang bersih dan responsif, dilengkapi fitur cetak laporan berstandar kedinasan lengkap dengan kop laporan dan tanda tangan petugas.

### B. Penanganan Bug & Debugging (*Troubleshooting Log*)
* **Isu 1: Pembuatan Schema Tabel dengan Primary Key Non-Default**:
  * *Penyebab*: Secara bawaan Laravel mengasumsikan primary key bernama `id`. Spesifikasi UKK mewajibkan nama primary key eksplisit (`id_user`, `id_alat`, `id_peminjaman`, dsb).
  * *Solusi*: Ditambahkan konfigurasi `$primaryKey = 'id_user'` (dan seterusnya) serta foreign key mapping eksplisit pada seluruh relasi Eloquent (`hasMany`, `belongsTo`, `hasOne`).
* **Isu 2: Eksekusi Multi-Statement Stored Routine di Laravel Migration**:
  * *Penyebab*: Driver PDO default memecah delimiter `;` sehingga pembuatan stored procedure/function kompleks sering mengalami syntax error.
  * *Solusi*: Menggunakan metode `DB::unprepared()` dengan deklarasi blok query lengkap yang dieksekusi secara native oleh database server MySQL.

### C. Rencana Pengembangan Lanjutan (*Future Roadmap*)
1. **Fitur Notifikasi WhatsApp / Email**: Pengiriman notifikasi pengingat H-1 sebelum jatuh tempo peminjaman alat ke akun siswa.
2. **Integrasi Barcode / QR-Code Scanner**: Pemindaian fisik kode alat menggunakan kamera ponsel saat proses penyerahan dan penerimaan kembali barang.
3. **Ekspor Laporan Multi-Format**: Penambahan opsi ekspor langsung dalam format Microsoft Excel (`.xlsx`) dan file PDF native menggunakan library DomPDF.

