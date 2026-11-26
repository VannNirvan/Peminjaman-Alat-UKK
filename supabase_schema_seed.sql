-- ============================================================================
-- SKEMA DATABASE & DATA AWAL (SUPABASE / POSTGRESQL)
-- Aplikasi Peminjaman Alat SMK Telekomunikasi Darul 'Ulum (DU)
-- Mencakup: 6 Tabel Relasional, Stored Function, 2 Trigger Stok Otomatis,
-- Stored Procedure Pengembalian, serta Data Realistis Siap Uji UKK.
-- ============================================================================

CREATE EXTENSION IF NOT EXISTS pgcrypto WITH SCHEMA extensions;

-- Bersihkan objek lama agar script aman dijalankan ulang di SQL Editor Supabase
DROP PROCEDURE IF EXISTS sp_proses_pengembalian(BIGINT, DATE, VARCHAR, TEXT);
DROP TRIGGER IF EXISTS trg_after_insert_pengembalian ON pengembalian;
DROP TRIGGER IF EXISTS trg_after_approve_peminjaman ON peminjaman;
DROP FUNCTION IF EXISTS fn_trg_after_insert_pengembalian();
DROP FUNCTION IF EXISTS fn_trg_after_approve_peminjaman();
DROP FUNCTION IF EXISTS fn_hitung_denda(DATE, DATE, NUMERIC, INT);

DROP TABLE IF EXISTS log_aktivitas CASCADE;
DROP TABLE IF EXISTS pengembalian CASCADE;
DROP TABLE IF EXISTS peminjaman CASCADE;
DROP TABLE IF EXISTS alat CASCADE;
DROP TABLE IF EXISTS kategori CASCADE;
DROP TABLE IF EXISTS users CASCADE;

-- 1. Tabel users
CREATE TABLE users (
    id_user BIGSERIAL PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'peminjam' CHECK (role IN ('admin', 'petugas', 'peminjam')),
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);

-- 2. Tabel kategori
CREATE TABLE kategori (
    id_kategori BIGSERIAL PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);

-- 3. Tabel alat
CREATE TABLE alat (
    id_alat BIGSERIAL PRIMARY KEY,
    id_kategori BIGINT NOT NULL REFERENCES kategori(id_kategori) ON DELETE RESTRICT,
    kode_alat VARCHAR(30) NOT NULL UNIQUE,
    nama_alat VARCHAR(150) NOT NULL,
    stok_total INT NOT NULL DEFAULT 1 CHECK (stok_total >= 1),
    stok_tersedia INT NOT NULL DEFAULT 1 CHECK (stok_tersedia >= 0),
    denda_per_hari NUMERIC(10, 2) NOT NULL DEFAULT 0.00 CHECK (denda_per_hari >= 0),
    kondisi VARCHAR(30) NOT NULL DEFAULT 'Baik' CHECK (kondisi IN ('Baik', 'Rusak Ringan', 'Rusak Berat')),
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);

-- 4. Tabel peminjaman
CREATE TABLE peminjaman (
    id_peminjaman BIGSERIAL PRIMARY KEY,
    id_user BIGINT NOT NULL REFERENCES users(id_user) ON DELETE CASCADE,
    id_petugas BIGINT NULL REFERENCES users(id_user) ON DELETE SET NULL,
    id_alat BIGINT NOT NULL REFERENCES alat(id_alat) ON DELETE CASCADE,
    jumlah_pinjam INT NOT NULL DEFAULT 1 CHECK (jumlah_pinjam >= 1),
    tgl_pinjam DATE NOT NULL,
    tgl_rencana_kembali DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending' CHECK (status IN ('Pending', 'Disetujui', 'Ditolak', 'Dikembalikan')),
    keperluan TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);

-- 5. Tabel pengembalian
CREATE TABLE pengembalian (
    id_pengembalian BIGSERIAL PRIMARY KEY,
    id_peminjaman BIGINT NOT NULL UNIQUE REFERENCES peminjaman(id_peminjaman) ON DELETE CASCADE,
    tgl_kembali_aktual DATE NOT NULL,
    terlambat_hari INT NOT NULL DEFAULT 0 CHECK (terlambat_hari >= 0),
    total_denda NUMERIC(10, 2) NOT NULL DEFAULT 0.00 CHECK (total_denda >= 0),
    kondisi_kembali VARCHAR(30) NOT NULL DEFAULT 'Baik' CHECK (kondisi_kembali IN ('Baik', 'Rusak Ringan', 'Rusak Berat')),
    catatan TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);

-- 6. Tabel log_aktivitas
CREATE TABLE log_aktivitas (
    id_log BIGSERIAL PRIMARY KEY,
    id_user BIGINT NULL REFERENCES users(id_user) ON DELETE SET NULL,
    aksi VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    waktu TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_alat_kategori ON alat(id_kategori);
CREATE INDEX idx_peminjaman_user ON peminjaman(id_user);
CREATE INDEX idx_peminjaman_petugas ON peminjaman(id_petugas);
CREATE INDEX idx_peminjaman_alat ON peminjaman(id_alat);
CREATE INDEX idx_peminjaman_status ON peminjaman(status);
CREATE INDEX idx_log_user ON log_aktivitas(id_user);
CREATE INDEX idx_log_waktu ON log_aktivitas(waktu DESC);

-- Aktifkan RLS & batasi akses Data API publik Supabase
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE kategori ENABLE ROW LEVEL SECURITY;
ALTER TABLE alat ENABLE ROW LEVEL SECURITY;
ALTER TABLE peminjaman ENABLE ROW LEVEL SECURITY;
ALTER TABLE pengembalian ENABLE ROW LEVEL SECURITY;
ALTER TABLE log_aktivitas ENABLE ROW LEVEL SECURITY;

REVOKE ALL ON TABLE users, kategori, alat, peminjaman, pengembalian, log_aktivitas FROM anon, authenticated;

-- ============================================================================
-- RUTINITAS BASIS DATA TINGKAT LANJUT (PL/pgSQL)
-- ============================================================================

-- 1. Stored Function: fn_hitung_denda
CREATE OR REPLACE FUNCTION fn_hitung_denda(
    p_tgl_rencana DATE,
    p_tgl_aktual DATE,
    p_denda_per_hari NUMERIC,
    p_jumlah_pinjam INT
) RETURNS NUMERIC(10, 2)
LANGUAGE plpgsql
IMMUTABLE
AS $$
DECLARE
    v_selisih INT := 0;
    v_total_denda NUMERIC(10, 2) := 0.00;
BEGIN
    v_selisih := (p_tgl_aktual - p_tgl_rencana);
    IF v_selisih > 0 THEN
        v_total_denda := v_selisih * p_denda_per_hari * p_jumlah_pinjam;
    END IF;
    RETURN v_total_denda;
END;
$$;

-- 2. Trigger Function: trg_after_approve_peminjaman
CREATE OR REPLACE FUNCTION fn_trg_after_approve_peminjaman()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    IF OLD.status = 'Pending' AND NEW.status = 'Disetujui' THEN
        UPDATE alat
        SET stok_tersedia = stok_tersedia - NEW.jumlah_pinjam,
            updated_at = NOW()
        WHERE id_alat = NEW.id_alat;

        INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu)
        VALUES (
            NEW.id_petugas,
            'Approval Peminjaman',
            'Peminjaman ID #' || NEW.id_peminjaman || ' disetujui. Stok alat berkurang ' || NEW.jumlah_pinjam || ' unit.',
            NOW()
        );
    END IF;
    RETURN NEW;
END;
$$;

CREATE TRIGGER trg_after_approve_peminjaman
AFTER UPDATE ON peminjaman
FOR EACH ROW
EXECUTE FUNCTION fn_trg_after_approve_peminjaman();

-- 3. Trigger Function: trg_after_insert_pengembalian
CREATE OR REPLACE FUNCTION fn_trg_after_insert_pengembalian()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
DECLARE
    v_id_alat BIGINT;
    v_jumlah_pinjam INT;
    v_id_user BIGINT;
BEGIN
    SELECT id_alat, jumlah_pinjam, id_user
    INTO v_id_alat, v_jumlah_pinjam, v_id_user
    FROM peminjaman
    WHERE id_peminjaman = NEW.id_peminjaman;

    UPDATE peminjaman
    SET status = 'Dikembalikan',
        updated_at = NOW()
    WHERE id_peminjaman = NEW.id_peminjaman;

    UPDATE alat
    SET stok_tersedia = stok_tersedia + v_jumlah_pinjam,
        updated_at = NOW()
    WHERE id_alat = v_id_alat;

    INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu)
    VALUES (
        v_id_user,
        'Pengembalian Alat',
        'Pengembalian ID #' || NEW.id_pengembalian || ' untuk Peminjaman ID #' || NEW.id_peminjaman || ' berhasil dicatat. Stok dikembalikan ' || v_jumlah_pinjam || ' unit.',
        NOW()
    );

    RETURN NEW;
END;
$$;

CREATE TRIGGER trg_after_insert_pengembalian
AFTER INSERT ON pengembalian
FOR EACH ROW
EXECUTE FUNCTION fn_trg_after_insert_pengembalian();

-- 4. Stored Procedure: sp_proses_pengembalian
CREATE OR REPLACE PROCEDURE sp_proses_pengembalian(
    IN p_id_peminjaman BIGINT,
    IN p_tgl_aktual DATE,
    IN p_kondisi_kembali VARCHAR(50),
    IN p_catatan TEXT
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_tgl_rencana DATE;
    v_jumlah_pinjam INT;
    v_denda_per_hari NUMERIC(10, 2);
    v_terlambat INT := 0;
    v_total_denda NUMERIC(10, 2) := 0.00;
BEGIN
    SELECT p.tgl_rencana_kembali, p.jumlah_pinjam, a.denda_per_hari
    INTO v_tgl_rencana, v_jumlah_pinjam, v_denda_per_hari
    FROM peminjaman p
    JOIN alat a ON p.id_alat = a.id_alat
    WHERE p.id_peminjaman = p_id_peminjaman;

    IF NOT FOUND THEN
        RAISE EXCEPTION 'Data peminjaman ID % tidak ditemukan', p_id_peminjaman;
    END IF;

    v_terlambat := (p_tgl_aktual - v_tgl_rencana);
    IF v_terlambat < 0 THEN
        v_terlambat := 0;
    END IF;

    v_total_denda := fn_hitung_denda(v_tgl_rencana, p_tgl_aktual, v_denda_per_hari, v_jumlah_pinjam);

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
$$;

-- ============================================================================
-- DATA AWAL REALISTIS SMK TELEKOMUNIKASI DU (Password default: password123)
-- ============================================================================
DO $$
DECLARE
    v_pw TEXT := extensions.crypt('password123', extensions.gen_salt('bf', 10));
    u_admin BIGINT;
    u_petugas BIGINT;
    u_ahmad BIGINT;
    u_nadia BIGINT;
    u_bagas BIGINT;
    u_hendra BIGINT;
    u_siti BIGINT;
    u_rafi BIGINT;

    k_multi BIGINT;
    k_olah BIGINT;
    k_lab BIGINT;
    k_seni BIGINT;

    a_proyektor BIGINT;
    a_layar BIGINT;
    a_presenter BIGINT;
    a_speaker BIGINT;
    a_basket BIGINT;
    a_futsal BIGINT;
    a_raket BIGINT;
    a_stopwatch BIGINT;
    a_mikroskop BIGINT;
    a_neraca BIGINT;
    a_anatomi BIGINT;
    a_megaphone BIGINT;
    a_keyboard BIGINT;
    a_kabel BIGINT;

    v_pid BIGINT;
BEGIN
    -- 1. Pengguna (8 akun)
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Administrator Sistem', 'admin', v_pw, 'admin') RETURNING id_user INTO u_admin;
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Petugas Sarpras UKK', 'petugas', v_pw, 'petugas') RETURNING id_user INTO u_petugas;
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Ahmad Siswa Peminjam', 'peminjam', v_pw, 'peminjam') RETURNING id_user INTO u_ahmad;
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Nadia Putri Rahmawati (XI TKJ 1)', 'nadia.tkj', v_pw, 'peminjam') RETURNING id_user INTO u_nadia;
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Bagas Adi Saputra (XII RPL 2)', 'bagas.rpl', v_pw, 'peminjam') RETURNING id_user INTO u_bagas;
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Bapak Hendra Wijaya, S.Pd.', 'hendra.guru', v_pw, 'peminjam') RETURNING id_user INTO u_hendra;
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Ibu Siti Aminah, S.Si.', 'siti.ipa', v_pw, 'peminjam') RETURNING id_user INTO u_siti;
    INSERT INTO users (nama_lengkap, username, password, role) VALUES ('Rafi Maulana Akbar (OSIS)', 'rafi.osis', v_pw, 'peminjam') RETURNING id_user INTO u_rafi;

    -- 2. Kategori (4 kategori ruang)
    INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('Multimedia & Kelas', 'Peralatan proyektor kelas, pointer presentasi, layar infocus, dan audio pembelajaran.') RETURNING id_kategori INTO k_multi;
    INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('Olahraga & Penjaskes', 'Peralatan olahraga pembelajaran penjaskes, bola basket, futsal, bulutangkis, dan stopwatch.') RETURNING id_kategori INTO k_olah;
    INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('Laboratorium IPA & Sains', 'Peralatan praktikum IPA sains, mikroskop siswa, neraca ohaus, dan alat peraga anatomi.') RETURNING id_kategori INTO k_lab;
    INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('Kesenian & Upacara Sekolah', 'Peralatan upacara bendera, megaphone sekolah, keyboard musik, dan kabel perpanjangan listrik.') RETURNING id_kategori INTO k_seni;

    -- 3. Master Alat (14 jenis alat)
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_multi, 'ALT-SKL-001', 'Proyektor InFocus Epson EB-E500 3300 Lumens', 5, 5, 15000.00, 'Baik') RETURNING id_alat INTO a_proyektor;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_multi, 'ALT-SKL-002', 'Layar Proyektor Tripod Stand 70 Inch', 6, 6, 5000.00, 'Baik') RETURNING id_alat INTO a_layar;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_multi, 'ALT-SKL-003', 'Wireless Laser Presenter Logitech R400', 10, 10, 3000.00, 'Baik') RETURNING id_alat INTO a_presenter;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_multi, 'ALT-SKL-004', 'Speaker Portable Wireless + Mic Guru', 4, 4, 10000.00, 'Baik') RETURNING id_alat INTO a_speaker;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_olah, 'ALT-SKL-005', 'Bola Basket Molten BG3800 Original Perbasi', 12, 12, 5000.00, 'Baik') RETURNING id_alat INTO a_basket;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_olah, 'ALT-SKL-006', 'Bola Futsal Mikasa FS450B Resmi', 10, 10, 5000.00, 'Baik') RETURNING id_alat INTO a_futsal;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_olah, 'ALT-SKL-007', 'Set Raket & Net Bulutangkis Yonex', 8, 8, 5000.00, 'Rusak Ringan') RETURNING id_alat INTO a_raket;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_olah, 'ALT-SKL-008', 'Stopwatch Digital Penjaskes 100-Memory', 8, 8, 3000.00, 'Baik') RETURNING id_alat INTO a_stopwatch;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_lab, 'ALT-SKL-009', 'Mikroskop Siswa Monokuler XSP-12 Praktikum IPA', 8, 8, 10000.00, 'Baik') RETURNING id_alat INTO a_mikroskop;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_lab, 'ALT-SKL-010', 'Neraca Ohaus 3 Lengan Praktikum Fisika', 6, 6, 5000.00, 'Baik') RETURNING id_alat INTO a_neraca;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_lab, 'ALT-SKL-011', 'Model Anatomi Rangka Tubuh Manusia', 3, 3, 10000.00, 'Baik') RETURNING id_alat INTO a_anatomi;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_seni, 'ALT-SKL-012', 'Megaphone TOA ZR-2015W Upacara Sekolah', 4, 4, 7500.00, 'Baik') RETURNING id_alat INTO a_megaphone;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_seni, 'ALT-SKL-013', 'Keyboard Musik Yamaha PSR-F52 Sekolah', 3, 3, 15000.00, 'Baik') RETURNING id_alat INTO a_keyboard;
    INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi) VALUES (k_seni, 'ALT-SKL-014', 'Kabel Roll Listrik Sekolah 25 Meter', 7, 7, 5000.00, 'Baik') RETURNING id_alat INTO a_kabel;

    INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu)
    VALUES (u_admin, 'Inisialisasi Sistem', 'Data master pengguna, kategori, dan 14 peralatan sekolah SMK Telekomunikasi DU berhasil dimuat.', NOW() - INTERVAL '20 days');

    -- 4. Skenario A: 9 Riwayat Pengembalian Selesai (memicu Trigger & Stored Procedure)
    -- #1 Mikroskop (tepat waktu)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_siti, a_mikroskop, 2, CURRENT_DATE - 18, CURRENT_DATE - 15, 'Pending', 'Praktikum pengamatan sel tumbuhan kelas X TKJ') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 15, 'Baik', 'Lensa objektif bersih dan kotak penyimpanan lengkap.');

    -- #2 Basket (terlambat 2 hari -> Rp 30.000)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_hendra, a_basket, 3, CURRENT_DATE - 16, CURRENT_DATE - 14, 'Pending', 'Materi permainan bola besar kelas XI di lapangan utama') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 12, 'Baik', 'Terlambat 2 hari karena tersimpan di ruang olahraga, denda Rp 30.000 lunas.');

    -- #3 Speaker (terlambat 1 hari -> Rp 10.000)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_rafi, a_speaker, 1, CURRENT_DATE - 13, CURRENT_DATE - 11, 'Pending', 'Rapat koordinasi pengurus OSIS di aula sekolah') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 10, 'Baik', 'Unit speaker, 2 mikrofon wireless, dan kabel pengisi daya lengkap. Denda tunai lunas.');

    -- #4 Raket (rusak ringan, tepat waktu)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_nadia, a_raket, 2, CURRENT_DATE - 11, CURRENT_DATE - 9, 'Pending', 'Latihan rutin ekstrakurikuler bulutangkis sore') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 9, 'Rusak Ringan', 'Senar pada 1 raket agak kendor dan grip aus, tiang net aman.');

    -- #5 Neraca (tepat waktu)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_siti, a_neraca, 2, CURRENT_DATE - 9, CURRENT_DATE - 7, 'Pending', 'Praktikum pengukuran massa benda fisika dasar') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 7, 'Baik', 'Kalibrasi tiga lengan presisi dan dikembalikan tepat waktu.');

    -- #6 Keyboard (terlambat 2 hari -> Rp 30.000)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_bagas, a_keyboard, 1, CURRENT_DATE - 8, CURRENT_DATE - 6, 'Pending', 'Latihan pengiring paduan suara upacara bendera') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 4, 'Baik', 'Adaptor ori, stand partitur, dan tas keyboard lengkap. Denda keterlambatan lunas.');

    -- #7 Proyektor (tepat waktu)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_ahmad, a_proyektor, 1, CURRENT_DATE - 6, CURRENT_DATE - 4, 'Pending', 'Presentasi sidang proposal proyek UKK Rekayasa Perangkat Lunak') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 4, 'Baik', 'Kabel HDMI, kabel daya, remote, dan tas proyektor lengkap.');

    -- #8 Stopwatch (terlambat 1 hari -> Rp 9.000)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_hendra, a_stopwatch, 3, CURRENT_DATE - 5, CURRENT_DATE - 3, 'Pending', 'Pengambilan nilai lari jarak pendek 100 meter kelas X') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE - 2, 'Baik', 'Seluruh tombol timer dan tali gantungan berfungsi baik, denda Rp 9.000 dibayar.');

    -- #9 Kabel Roll (selesai hari ini)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_rafi, a_kabel, 2, CURRENT_DATE - 2, CURRENT_DATE, 'Pending', 'Instalasi daya stan bazar kewirausahaan siswa') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;
    CALL sp_proses_pengembalian(v_pid, CURRENT_DATE, 'Baik', 'Gulungan kabel 25 meter rapi dan lampu indikator sakelar menyala normal.');

    -- 5. Skenario B: 4 Pinjaman Aktif (2 Terlambat, 2 Dalam Batas)
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_rafi, a_megaphone, 1, CURRENT_DATE - 6, CURRENT_DATE - 3, 'Pending', 'Latihan gabungan baris-berbaris Paskibra sekolah') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;

    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_bagas, a_layar, 1, CURRENT_DATE - 4, CURRENT_DATE - 1, 'Pending', 'Demo aplikasi pameran karya jurusan RPL di ruang serbaguna') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;

    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_nadia, a_presenter, 1, CURRENT_DATE - 2, CURRENT_DATE, 'Pending', 'Presentasi topologi jaringan komputer kelas XI TKJ 1') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;

    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_ahmad, a_futsal, 2, CURRENT_DATE - 1, CURRENT_DATE + 2, 'Pending', 'Latihan tanding persahabatan futsal antar kelas') RETURNING id_peminjaman INTO v_pid;
    UPDATE peminjaman SET status = 'Disetujui', id_petugas = u_petugas WHERE id_peminjaman = v_pid;

    -- 6. Skenario C: 2 Permohonan Pending
    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_siti, a_anatomi, 1, CURRENT_DATE, CURRENT_DATE + 2, 'Pending', 'Peraga materi sistem gerak manusia di laboratorium IPA');

    INSERT INTO peminjaman (id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_ahmad, a_mikroskop, 2, CURRENT_DATE, CURRENT_DATE + 3, 'Pending', 'Pengamatan preparat biologi kelompok 3');

    -- 7. Skenario D: 1 Permohonan Ditolak
    INSERT INTO peminjaman (id_user, id_petugas, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan)
    VALUES (u_rafi, u_petugas, a_keyboard, 1, CURRENT_DATE - 3, CURRENT_DATE - 1, 'Ditolak', 'Dipinjam keluar lingkungan sekolah tanpa surat izin pembina.');
END $$;
