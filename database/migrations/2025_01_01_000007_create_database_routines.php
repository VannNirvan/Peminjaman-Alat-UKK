<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Database Function: fn_hitung_denda
        DB::unprepared("DROP FUNCTION IF EXISTS fn_hitung_denda;");
        DB::unprepared("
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
        ");

        // 2. Trigger: trg_after_approve_peminjaman
        DB::unprepared("DROP TRIGGER IF EXISTS trg_after_approve_peminjaman;");
        DB::unprepared("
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
        ");

        // 3. Trigger: trg_after_insert_pengembalian
        DB::unprepared("DROP TRIGGER IF EXISTS trg_after_insert_pengembalian;");
        DB::unprepared("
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
        ");

        // 4. Stored Procedure: sp_proses_pengembalian
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_proses_pengembalian;");
        DB::unprepared("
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
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_proses_pengembalian;");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_after_insert_pengembalian;");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_after_approve_peminjaman;");
        DB::unprepared("DROP FUNCTION IF EXISTS fn_hitung_denda;");
    }
};

