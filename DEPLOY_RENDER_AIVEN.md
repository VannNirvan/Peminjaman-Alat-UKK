# Panduan Deploy Gratis 100%: Render.com + Aiven MySQL

Panduan ini menyiapkan website **Peminjaman Alat SMK Telekomunikasi DU** agar online 24 jam secara gratis tanpa kartu kredit menggunakan **Aiven for MySQL (Free)** dan **Render.com (Free Docker Web Service)**.

---

## Tahap 1: Buat Database MySQL Gratis di Aiven.io

1. Buka [https://console.aiven.io](https://console.aiven.io) lalu masuk menggunakan akun **GitHub**.
2. Klik **Create service** -> pilih **MySQL**.
3. Pada pilihan **Cloud & Plan**:
   - Pilih **Free Plan** (DigitalOcean / AWS Singapore jika tersedia).
   - Beri nama service, misalnya `mysql-ukk-smkdu`.
   - Klik **Create free service** dan tunggu 2 sampai 3 menit sampai status berubah menjadi **Running**.
4. Buka halaman **Overview** service MySQL tersebut, lalu catat 5 data koneksi berikut:
   - `Host` (contoh: `mysql-xxxx.aivencloud.com`)
   - `Port` (contoh: `12345`)
   - `Database name` (biasanya `defaultdb`)
   - `User` (biasanya `avnadmin`)
   - `Password` (klik tombol *Copy*)

> **Catatan Penting:** Jangan tutup halaman Aiven dulu sebelum menyalin 5 nilai di atas ke Render pada Tahap 3.

---

## Tahap 2: Upload Project `e:\UKK` ke GitHub

1. Buka [https://github.com/new](https://github.com/new), buat repositori baru (boleh **Private** maupun **Public**), misalnya `ukk-peminjaman-alat-smkdu`, tanpa mencentang README.
2. Buka PowerShell di folder `e:\UKK`, lalu jalankan:

```powershell
git init
git add .
git commit -m "Siapkan aplikasi Peminjaman Alat SMK Telekomunikasi DU untuk Render + Aiven"
git branch -M main
git remote add origin https://github.com/USERNAME_ANDA/ukk-peminjaman-alat-smkdu.git
git push -u origin main
```

*(File `.env` lokal otomatis diabaikan oleh `.gitignore` sehingga kredensial lokal aman.)*

---

## Tahap 3: Deploy Web Laravel di Render.com (Gratis)

1. Buka [https://dashboard.render.com](https://dashboard.render.com) lalu masuk dengan akun **GitHub**.
2. Klik **New +** -> pilih **Blueprint** (atau **Web Service**):
   - Jika memilih **Blueprint**: pilih repositori GitHub Anda -> Render otomatis membaca file `render.yaml` yang sudah disiapkan!
3. Isi variabel yang diminta (**Environment Variables**):
   - `APP_KEY`: buat sekali di lokal dengan `php artisan key:generate --show` (contoh format `base64:...`)
   - `APP_URL`: alamat Render Anda (contoh `https://peminjaman-alat-smk-telkom-du.onrender.com`)
   - `DB_HOST`: *Host* dari Aiven
   - `DB_PORT`: *Port* dari Aiven
   - `DB_DATABASE`: `defaultdb` (sesuai Aiven)
   - `DB_USERNAME`: `avnadmin` (sesuai Aiven)
   - `DB_PASSWORD`: *Password* dari Aiven
   - *(Opsional jika ingin verifikasi sertifikat penuh: isi `DB_SSL_CA_PEM` dengan isi file `ca.pem` dari Aiven dan ubah `DB_SSL_VERIFY=true`.)*
4. Klik **Apply / Create Web Service** dan tunggu proses build Docker selesai (sekitar 3 sampai 5 menit).
5. Saat server pertama kali menyala, `docker/entrypoint.sh` akan otomatis:
   - Membuat seluruh 6 tabel beserta **Trigger**, **Stored Function (`fn_hitung_denda`)**, dan **Stored Procedure (`sp_proses_pengembalian`)** di Aiven MySQL.
   - Mengisi data awal realistis SMK Telekomunikasi DU satu kali saja (saat tabel `users` masih kosong).

---

## Tahap 4 (Opsional): Cegah Render Free Tidur Saat Penilaian UKK

Paket gratis Render akan masuk mode *sleep* jika tidak ada pengunjung selama 15 menit. Agar website selalu terbuka instan saat penguji mengklik link:
1. Daftar gratis di [https://cron-job.org](https://cron-job.org).
2. Buat *Cronjob* baru dengan URL `https://NAMA-WEB-ANDA.onrender.com/up`.
3. Atur jadwal setiap **10 menit** sekali.

---

## Akun Uji Coba Setelah Online

- **Peminjam (Siswa/Guru):** `peminjam` / `password123`
- **Petugas Sarpras:** `petugas` / `password123`
- **Administrator:** `admin` / `password123`
