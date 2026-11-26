# Sistem Informasi Peminjaman Alat - SMK Telekomunikasi DU

Versi **Next.js 15 (App Router + TypeScript) + Supabase PostgreSQL** dari aplikasi **Sistem Informasi Peminjaman Alat SMK Telekomunikasi DU**, dirancang untuk deployment 100% gratis di **Vercel + Supabase** tanpa kehilangan logika bisnis maupun desain **Modern Editorial SaaS**.

## Fitur Utama

- **3 Peran Terpisah**: `admin`, `petugas`, dan `peminjam` (mendukung alias login `siswa`) dengan sesi JWT `HttpOnly` dan proteksi route berbasis `middleware.ts`.
- **Database PostgreSQL & PL/pgSQL**: Menggunakan Stored Function `fn_hitung_denda`, Stored Procedure `sp_proses_pengembalian`, serta Trigger stok otomatis (`trg_after_approve_peminjaman` dan `trg_after_insert_pengembalian`).
- **Tampilan Modern Editorial SaaS**: Landing Page dengan 5 transisi Organic Wave SVG, hero 3D frameless, panel statistik terpadu, simulator stok dan kalkulator denda interaktif, katalog multi-filter, serta cetak laporan resmi siap print/PDF (`/petugas/laporan/cetak`).

## Menjalankan Secara Lokal

1. Pasang dependensi:
   ```bash
   npm install
   ```
2. Salin `.env.example` menjadi `.env.local` lalu isi `DATABASE_URL` (dari Supabase) dan `SESSION_SECRET`.
3. Jalankan skrip [`supabase_schema_seed.sql`](./supabase_schema_seed.sql) di **Supabase SQL Editor**.
4. Jalankan server pengembangan:
   ```bash
   npm run dev
   ```

## Panduan Deploy Gratis (Vercel + Supabase)

Ikuti panduan lengkap langkah demi langkah pada file [`DEPLOY_VERCEL_SUPABASE.md`](./DEPLOY_VERCEL_SUPABASE.md).

## Akun Demo (Seed Data)

Semua akun bawaan menggunakan password `password123`:

| Peran | Username |
| :--- | :--- |
| Administrator | `admin` |
| Petugas Sarpras | `petugas` |
| Peminjam (Siswa/Guru) | `siswa` atau `ahmad` |
