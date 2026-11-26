# Panduan Deploy 100% Gratis: Vercel + Supabase (Next.js)

Website **Peminjaman Alat SMK Telekomunikasi DU** versi **Next.js (App Router + TypeScript) + Supabase PostgreSQL** siap online 24 jam penuh tanpa kartu kredit dan tanpa *sleep*.

---

## Tahap 1: Siapkan Database PostgreSQL di Supabase (Gratis)

1. Buka [https://supabase.com/dashboard](https://supabase.com/dashboard) lalu masuk memakai akun **GitHub**.
2. Klik **New project**:
   - **Name**: `ukk-peminjaman-alat`
   - **Database Password**: buat password kuat (simpan baik-baik!)
   - **Region**: `Southeast Asia (Singapore)`
   - Klik **Create new project** dan tunggu 1 sampai 2 menit hingga selesai.
3. Buka menu **SQL Editor** di bilah kiri -> klik **New query**.
4. Buka file `supabase_schema_seed.sql` dari folder project ini, salin seluruh isinya, tempel ke **SQL Editor** Supabase, lalu klik **Run**.
   - Script ini otomatis membuat 6 tabel (`users`, `kategori`, `alat`, `peminjaman`, `pengembalian`, `log_aktivitas`), fungsi `fn_hitung_denda`, 2 *Trigger* stok otomatis, *Stored Procedure* `sp_proses_pengembalian`, serta seluruh data awal SMK Telekomunikasi DU.
5. Klik tombol **Connect** di bagian atas dashboard Supabase -> pilih tab **Connection String (URI)** -> pilih mode **Transaction pooler** (port `6543`) atau **Session pooler** (port `5432`) -> salin URI-nya dan ganti `[YOUR-PASSWORD]` dengan password database Anda pada langkah 2.

---

## Tahap 2: Upload ke GitHub & Deploy ke Vercel (Gratis)

1. Push seluruh kode project ini ke repositori GitHub Anda.
2. Buka [https://vercel.com/new](https://vercel.com/new) lalu masuk dengan akun **GitHub**.
3. Pilih repositori GitHub Anda -> klik **Import**.
4. Buka bagian **Environment Variables** sebelum klik Deploy, lalu tambahkan 3 variabel berikut:
   - `DATABASE_URL` = tempel *Connection String URI* dari Supabase tadi
   - `SESSION_SECRET` = isi string acak panjang minimal 32 karakter (contoh: `smk-telkom-du-ukk-2026-secret-key-9876543210`)
   - `DATABASE_SSL` = `true`
5. Klik **Deploy** dan tunggu sekitar 1 sampai 2 menit.
6. Website Anda langsung online permanen di `https://NAMA-PROJECT.vercel.app`!

---

## Akun Uji Coba UKK (Password: `password123`)

- **Peminjam (Siswa & Guru):** `peminjam` / `password123`
- **Petugas Sarpras:** `petugas` / `password123`
- **Administrator:** `admin` / `password123`
