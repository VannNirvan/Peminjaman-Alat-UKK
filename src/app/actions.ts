"use server";

import { revalidatePath } from "next/cache";
import { redirect } from "next/navigation";
import {
  clearSessionCookie,
  dashboardPathForRole,
  getSessionUser,
  hashPassword,
  requireRole,
  setSessionCookie,
  verifyPassword,
  type UserRole,
} from "@/lib/auth";
import { isDatabaseConfigured, logActivity, query, withTransaction } from "@/lib/db";
import { setFlash } from "@/lib/flash";

function str(formData: FormData, key: string): string {
  const val = formData.get(key);
  return typeof val === "string" ? val.trim() : "";
}

function intVal(formData: FormData, key: string, fallback = 0): number {
  const n = parseInt(str(formData, key), 10);
  return Number.isFinite(n) ? n : fallback;
}

function numVal(formData: FormData, key: string, fallback = 0): number {
  const n = Number(str(formData, key));
  return Number.isFinite(n) ? n : fallback;
}

// ============================================================================
// AUTHENTICATION ACTIONS
// ============================================================================

export interface LoginActionState {
  error?: string;
  username?: string;
}

export async function loginAction(
  _prevState: LoginActionState,
  formData: FormData
): Promise<LoginActionState> {
  const rawUsername = str(formData, "username");
  const password = String(formData.get("password") ?? "");
  const remember = formData.get("remember") === "on" || formData.get("remember") === "1";

  if (!rawUsername) {
    return { error: "Username wajib diisi.", username: rawUsername };
  }
  if (!password) {
    return { error: "Password wajib diisi.", username: rawUsername };
  }

  if (!isDatabaseConfigured()) {
    return {
      error:
        "DATABASE_URL Supabase belum diatur. Silakan isi Environment Variables DATABASE_URL terlebih dahulu (lihat DEPLOY_VERCEL_SUPABASE.md).",
      username: rawUsername,
    };
  }

  let targetUsername = rawUsername;
  let userRow:
    | { id_user: number; nama_lengkap: string; username: string; password: string; role: UserRole }
    | undefined;

  try {
    const res = await query<{
      id_user: string;
      nama_lengkap: string;
      username: string;
      password: string;
      role: UserRole;
    }>(
      "SELECT id_user, nama_lengkap, username, password, role FROM users WHERE username = $1 LIMIT 1",
      [targetUsername]
    );

    let row = res.rows[0];
    // Alias 'siswa' -> 'peminjam' jika akun 'siswa' tidak terdaftar
    if (!row && targetUsername.toLowerCase() === "siswa") {
      targetUsername = "peminjam";
      const aliasRes = await query<{
        id_user: string;
        nama_lengkap: string;
        username: string;
        password: string;
        role: UserRole;
      }>(
        "SELECT id_user, nama_lengkap, username, password, role FROM users WHERE username = $1 LIMIT 1",
        ["peminjam"]
      );
      row = aliasRes.rows[0];
    }

    if (row) {
      userRow = {
        id_user: Number(row.id_user),
        nama_lengkap: row.nama_lengkap,
        username: row.username,
        password: row.password,
        role: row.role,
      };
    }
  } catch (err) {
    const msg = err instanceof Error ? err.message : "Gagal terhubung ke basis data.";
    return { error: `Koneksi database bermasalah: ${msg}`, username: rawUsername };
  }

  if (!userRow) {
    return {
      error: "Username atau password yang dimasukkan tidak sesuai.",
      username: rawUsername,
    };
  }

  const valid = await verifyPassword(password, userRow.password);
  if (!valid) {
    return {
      error: "Username atau password yang dimasukkan tidak sesuai.",
      username: rawUsername,
    };
  }

  await setSessionCookie(
    {
      id_user: userRow.id_user,
      nama_lengkap: userRow.nama_lengkap,
      username: userRow.username,
      role: userRow.role,
    },
    remember
  );

  await logActivity(
    "Autentikasi Login",
    `Pengguna ${userRow.nama_lengkap} (${userRow.username}) berhasil login ke sistem sebagai ${userRow.role}.`,
    userRow.id_user
  );

  await setFlash("success", `Selamat datang kembali, ${userRow.nama_lengkap}!`);
  redirect(dashboardPathForRole(userRow.role));
}

export async function logoutAction(): Promise<void> {
  const user = await getSessionUser();
  if (user && isDatabaseConfigured()) {
    await logActivity(
      "Autentikasi Logout",
      `Pengguna ${user.nama_lengkap} (${user.username}) telah logout dari sistem.`,
      user.id_user
    );
  }
  await clearSessionCookie();
  await setFlash("success", "Anda telah berhasil logout dari sistem.");
  redirect("/login");
}

// ============================================================================
// ADMIN: CRUD USERS
// ============================================================================

export async function createUserAction(formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const nama_lengkap = str(formData, "nama_lengkap");
  const username = str(formData, "username");
  const password = String(formData.get("password") ?? "");
  const role = str(formData, "role") as UserRole;

  if (!nama_lengkap || nama_lengkap.length > 100) {
    await setFlash("error", "Nama lengkap wajib diisi (maksimal 100 karakter).");
    redirect("/admin/users/create");
  }
  if (!username || !/^[a-zA-Z0-9._-]+$/.test(username) || username.length > 50) {
    await setFlash("error", "Username hanya boleh berisi huruf, angka, titik, strip, atau garis bawah.");
    redirect("/admin/users/create");
  }
  if (password.length < 6) {
    await setFlash("error", "Password minimal berjumlah 6 karakter.");
    redirect("/admin/users/create");
  }
  if (!["admin", "petugas", "peminjam"].includes(role)) {
    await setFlash("error", "Peran pengguna tidak valid.");
    redirect("/admin/users/create");
  }

  const existing = await query("SELECT 1 FROM users WHERE username = $1 LIMIT 1", [username]);
  if (existing.rowCount && existing.rowCount > 0) {
    await setFlash("error", "Username tersebut telah digunakan, silakan pilih username lain.");
    redirect("/admin/users/create");
  }

  const hashed = await hashPassword(password);
  await query(
    "INSERT INTO users (nama_lengkap, username, password, role, created_at, updated_at) VALUES ($1, $2, $3, $4, NOW(), NOW())",
    [nama_lengkap, username, hashed, role]
  );

  await logActivity(
    "Tambah User",
    `Admin menambahkan user baru: '${nama_lengkap}' (Username: ${username}, Role: ${role}).`,
    admin.id_user
  );
  await setFlash("success", `Pengguna ${nama_lengkap} berhasil ditambahkan!`);
  revalidatePath("/admin/users");
  redirect("/admin/users");
}

export async function updateUserAction(id: number, formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const nama_lengkap = str(formData, "nama_lengkap");
  const username = str(formData, "username");
  const password = String(formData.get("password") ?? "");
  const role = str(formData, "role") as UserRole;

  if (!nama_lengkap || !username || !["admin", "petugas", "peminjam"].includes(role)) {
    await setFlash("error", "Mohon lengkapi nama, username, dan peran pengguna dengan benar.");
    redirect(`/admin/users/${id}/edit`);
  }
  if (password && password.length < 6) {
    await setFlash("error", "Password baru minimal berjumlah 6 karakter.");
    redirect(`/admin/users/${id}/edit`);
  }

  const dup = await query("SELECT 1 FROM users WHERE username = $1 AND id_user <> $2 LIMIT 1", [
    username,
    id,
  ]);
  if (dup.rowCount && dup.rowCount > 0) {
    await setFlash("error", "Username tersebut sudah dipakai akun lain.");
    redirect(`/admin/users/${id}/edit`);
  }

  if (password) {
    const hashed = await hashPassword(password);
    await query(
      "UPDATE users SET nama_lengkap = $1, username = $2, password = $3, role = $4, updated_at = NOW() WHERE id_user = $5",
      [nama_lengkap, username, hashed, role, id]
    );
  } else {
    await query(
      "UPDATE users SET nama_lengkap = $1, username = $2, role = $3, updated_at = NOW() WHERE id_user = $4",
      [nama_lengkap, username, role, id]
    );
  }

  await logActivity(
    "Update User",
    `Admin memperbarui data pengguna: '${nama_lengkap}' (ID #${id}, Role: ${role}).`,
    admin.id_user
  );
  await setFlash("success", `Data pengguna ${nama_lengkap} berhasil diperbarui!`);
  revalidatePath("/admin/users");
  redirect("/admin/users");
}

export async function deleteUserAction(id: number): Promise<void> {
  const admin = await requireRole("admin");
  if (admin.id_user === id) {
    await setFlash("error", "Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.");
    redirect("/admin/users");
  }

  const res = await query<{ nama_lengkap: string; username: string }>(
    "DELETE FROM users WHERE id_user = $1 RETURNING nama_lengkap, username",
    [id]
  );
  const removed = res.rows[0];
  if (removed) {
    await logActivity(
      "Hapus User",
      `Admin menghapus pengguna: '${removed.nama_lengkap}' (Username: ${removed.username}, ID #${id}).`,
      admin.id_user
    );
    await setFlash("success", `Pengguna ${removed.nama_lengkap} telah berhasil dihapus dari sistem.`);
  }
  revalidatePath("/admin/users");
  redirect("/admin/users");
}

// ============================================================================
// ADMIN: CRUD KATEGORI
// ============================================================================

export async function createKategoriAction(formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const nama_kategori = str(formData, "nama_kategori");
  const deskripsi = str(formData, "deskripsi") || null;

  if (!nama_kategori || nama_kategori.length > 100) {
    await setFlash("error", "Nama kategori wajib diisi (maksimal 100 karakter).");
    redirect("/admin/kategori/create");
  }

  const res = await query<{ id_kategori: string }>(
    "INSERT INTO kategori (nama_kategori, deskripsi, created_at, updated_at) VALUES ($1, $2, NOW(), NOW()) RETURNING id_kategori",
    [nama_kategori, deskripsi]
  );
  await logActivity(
    "Tambah Kategori",
    `Admin menambahkan kategori baru: '${nama_kategori}' (ID #${res.rows[0]?.id_kategori}).`,
    admin.id_user
  );
  await setFlash("success", `Kategori '${nama_kategori}' berhasil ditambahkan!`);
  revalidatePath("/admin/kategori");
  redirect("/admin/kategori");
}

export async function updateKategoriAction(id: number, formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const nama_kategori = str(formData, "nama_kategori");
  const deskripsi = str(formData, "deskripsi") || null;

  if (!nama_kategori || nama_kategori.length > 100) {
    await setFlash("error", "Nama kategori wajib diisi (maksimal 100 karakter).");
    redirect(`/admin/kategori/${id}/edit`);
  }

  await query(
    "UPDATE kategori SET nama_kategori = $1, deskripsi = $2, updated_at = NOW() WHERE id_kategori = $3",
    [nama_kategori, deskripsi, id]
  );
  await logActivity(
    "Update Kategori",
    `Admin memperbarui data kategori: '${nama_kategori}' (ID #${id}).`,
    admin.id_user
  );
  await setFlash("success", `Kategori '${nama_kategori}' berhasil diperbarui!`);
  revalidatePath("/admin/kategori");
  redirect("/admin/kategori");
}

export async function deleteKategoriAction(id: number): Promise<void> {
  const admin = await requireRole("admin");
  const kat = await query<{ nama_kategori: string; alat_count: string }>(
    `SELECT k.nama_kategori, COUNT(a.id_alat)::text AS alat_count
     FROM kategori k LEFT JOIN alat a ON a.id_kategori = k.id_kategori
     WHERE k.id_kategori = $1 GROUP BY k.id_kategori`,
    [id]
  );
  const row = kat.rows[0];
  if (!row) {
    redirect("/admin/kategori");
  }
  const count = Number(row.alat_count);
  if (count > 0) {
    await setFlash(
      "error",
      `Kategori '${row.nama_kategori}' tidak dapat dihapus karena masih digunakan oleh ${count} data alat.`
    );
    redirect("/admin/kategori");
  }

  await query("DELETE FROM kategori WHERE id_kategori = $1", [id]);
  await logActivity(
    "Hapus Kategori",
    `Admin menghapus kategori: '${row.nama_kategori}' (ID #${id}).`,
    admin.id_user
  );
  await setFlash("success", `Kategori '${row.nama_kategori}' berhasil dihapus.`);
  revalidatePath("/admin/kategori");
  redirect("/admin/kategori");
}

// ============================================================================
// ADMIN: CRUD ALAT
// ============================================================================

export async function createAlatAction(formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const kode_alat = str(formData, "kode_alat");
  const nama_alat = str(formData, "nama_alat");
  const id_kategori = intVal(formData, "id_kategori");
  const stok_total = intVal(formData, "stok_total");
  const stok_tersedia = intVal(formData, "stok_tersedia");
  const denda_per_hari = numVal(formData, "denda_per_hari");
  const kondisi = str(formData, "kondisi");

  if (!kode_alat || !nama_alat || id_kategori <= 0) {
    await setFlash("error", "Kode alat, nama alat, dan kategori wajib diisi.");
    redirect("/admin/alat/create");
  }
  if (stok_total < 1 || stok_tersedia < 0 || stok_tersedia > stok_total) {
    await setFlash("error", "Stok tersedia tidak boleh kurang dari 0 atau melebihi stok total.");
    redirect("/admin/alat/create");
  }
  if (!["Baik", "Rusak Ringan", "Rusak Berat"].includes(kondisi)) {
    await setFlash("error", "Kondisi barang tidak valid.");
    redirect("/admin/alat/create");
  }

  const dup = await query("SELECT 1 FROM alat WHERE kode_alat = $1 LIMIT 1", [kode_alat]);
  if (dup.rowCount && dup.rowCount > 0) {
    await setFlash("error", "Kode alat tersebut sudah terdaftar.");
    redirect("/admin/alat/create");
  }

  await query(
    `INSERT INTO alat (id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, denda_per_hari, kondisi, created_at, updated_at)
     VALUES ($1, $2, $3, $4, $5, $6, $7, NOW(), NOW())`,
    [id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, Math.max(0, denda_per_hari), kondisi]
  );

  await logActivity(
    "Tambah Alat",
    `Admin menambahkan alat baru: '${nama_alat}' (Kode: ${kode_alat}, Stok Total: ${stok_total}).`,
    admin.id_user
  );
  await setFlash("success", `Alat '${nama_alat}' berhasil ditambahkan ke inventaris!`);
  revalidatePath("/admin/alat");
  revalidatePath("/");
  redirect("/admin/alat");
}

export async function updateAlatAction(id: number, formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const kode_alat = str(formData, "kode_alat");
  const nama_alat = str(formData, "nama_alat");
  const id_kategori = intVal(formData, "id_kategori");
  const stok_total = intVal(formData, "stok_total");
  const stok_tersedia = intVal(formData, "stok_tersedia");
  const denda_per_hari = numVal(formData, "denda_per_hari");
  const kondisi = str(formData, "kondisi");

  if (!kode_alat || !nama_alat || id_kategori <= 0) {
    await setFlash("error", "Kode alat, nama alat, dan kategori wajib diisi.");
    redirect(`/admin/alat/${id}/edit`);
  }
  if (stok_total < 1 || stok_tersedia < 0 || stok_tersedia > stok_total) {
    await setFlash("error", "Stok tersedia tidak boleh melebihi stok total.");
    redirect(`/admin/alat/${id}/edit`);
  }

  const dup = await query("SELECT 1 FROM alat WHERE kode_alat = $1 AND id_alat <> $2 LIMIT 1", [
    kode_alat,
    id,
  ]);
  if (dup.rowCount && dup.rowCount > 0) {
    await setFlash("error", "Kode alat tersebut sudah digunakan oleh alat lain.");
    redirect(`/admin/alat/${id}/edit`);
  }

  await query(
    `UPDATE alat SET id_kategori = $1, kode_alat = $2, nama_alat = $3, stok_total = $4, stok_tersedia = $5, denda_per_hari = $6, kondisi = $7, updated_at = NOW()
     WHERE id_alat = $8`,
    [id_kategori, kode_alat, nama_alat, stok_total, stok_tersedia, Math.max(0, denda_per_hari), kondisi, id]
  );

  await logActivity(
    "Update Alat",
    `Admin memperbarui data alat: '${nama_alat}' (Kode: ${kode_alat}, ID #${id}).`,
    admin.id_user
  );
  await setFlash("success", `Data alat '${nama_alat}' berhasil diperbarui!`);
  revalidatePath("/admin/alat");
  revalidatePath("/");
  redirect("/admin/alat");
}

export async function deleteAlatAction(id: number): Promise<void> {
  const admin = await requireRole("admin");
  const alatRes = await query<{ nama_alat: string; kode_alat: string }>(
    "SELECT nama_alat, kode_alat FROM alat WHERE id_alat = $1",
    [id]
  );
  const alat = alatRes.rows[0];
  if (!alat) redirect("/admin/alat");

  const activeRes = await query<{ cnt: string }>(
    "SELECT COUNT(*)::text AS cnt FROM peminjaman WHERE id_alat = $1 AND status IN ('Pending', 'Disetujui')",
    [id]
  );
  const activeCount = Number(activeRes.rows[0]?.cnt ?? 0);
  if (activeCount > 0) {
    await setFlash(
      "error",
      `Alat '${alat.nama_alat}' tidak dapat dihapus karena sedang dalam proses peminjaman aktif (${activeCount} transaksi).`
    );
    redirect("/admin/alat");
  }

  await query("DELETE FROM alat WHERE id_alat = $1", [id]);
  await logActivity(
    "Hapus Alat",
    `Admin menghapus alat: '${alat.nama_alat}' (Kode: ${alat.kode_alat}, ID #${id}).`,
    admin.id_user
  );
  await setFlash("success", `Alat '${alat.nama_alat}' telah dihapus dari inventaris.`);
  revalidatePath("/admin/alat");
  revalidatePath("/");
  redirect("/admin/alat");
}

// ============================================================================
// ADMIN: CRUD PEMINJAMAN
// ============================================================================

export async function createPeminjamanAdminAction(formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const id_user = intVal(formData, "id_user");
  const id_alat = intVal(formData, "id_alat");
  const jumlah_pinjam = intVal(formData, "jumlah_pinjam", 1);
  const tgl_pinjam = str(formData, "tgl_pinjam");
  const tgl_rencana_kembali = str(formData, "tgl_rencana_kembali");
  const status = str(formData, "status");
  const keperluan = str(formData, "keperluan") || null;

  if (!id_user || !id_alat || jumlah_pinjam < 1 || !tgl_pinjam || !tgl_rencana_kembali) {
    await setFlash("error", "Lengkapi seluruh kolom transaksi peminjaman dengan benar.");
    redirect("/admin/peminjaman/create");
  }
  if (tgl_rencana_kembali < tgl_pinjam) {
    await setFlash("error", "Tanggal rencana kembali tidak boleh sebelum tanggal pinjam.");
    redirect("/admin/peminjaman/create");
  }

  try {
    const newId = await withTransaction(async (client) => {
      const alatRes = await client.query<{ nama_alat: string; stok_tersedia: number }>(
        "SELECT nama_alat, stok_tersedia FROM alat WHERE id_alat = $1 FOR UPDATE",
        [id_alat]
      );
      const alat = alatRes.rows[0];
      if (!alat) throw new Error("Data alat tidak ditemukan.");
      if (alat.stok_tersedia < jumlah_pinjam) {
        throw new Error(
          `Stok alat '${alat.nama_alat}' tidak mencukupi (Tersedia: ${alat.stok_tersedia}, Diminta: ${jumlah_pinjam}).`
        );
      }

      const ins = await client.query<{ id_peminjaman: string }>(
        `INSERT INTO peminjaman (id_user, id_petugas, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan, created_at, updated_at)
         VALUES ($1, $2, $3, $4, $5, $6, 'Pending', $7, NOW(), NOW()) RETURNING id_peminjaman`,
        [id_user, status === "Disetujui" ? admin.id_user : null, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, keperluan]
      );
      const pid = Number(ins.rows[0].id_peminjaman);

      if (status === "Disetujui") {
        // Memicu Trigger trg_after_approve_peminjaman di PostgreSQL
        await client.query(
          "UPDATE peminjaman SET status = 'Disetujui', id_petugas = $1, updated_at = NOW() WHERE id_peminjaman = $2",
          [admin.id_user, pid]
        );
      }

      await logActivity(
        "Tambah Peminjaman (Admin)",
        `Admin menginputkan peminjaman ID #${pid} untuk user ID #${id_user} (Status: ${status}).`,
        admin.id_user,
        client
      );
      return pid;
    });

    await setFlash("success", `Data peminjaman ID #${newId} berhasil disimpan!`);
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal menyimpan peminjaman.");
    redirect("/admin/peminjaman/create");
  }

  revalidatePath("/admin/peminjaman");
  redirect("/admin/peminjaman");
}

export async function updatePeminjamanAdminAction(id: number, formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const tgl_pinjam = str(formData, "tgl_pinjam");
  const tgl_rencana_kembali = str(formData, "tgl_rencana_kembali");
  const newStatus = str(formData, "status");
  const keperluan = str(formData, "keperluan") || null;

  if (!tgl_pinjam || !tgl_rencana_kembali || tgl_rencana_kembali < tgl_pinjam) {
    await setFlash("error", "Tanggal rencana kembali tidak boleh sebelum tanggal pinjam.");
    redirect(`/admin/peminjaman/${id}/edit`);
  }

  try {
    await withTransaction(async (client) => {
      const pRes = await client.query<{
        id_alat: string;
        jumlah_pinjam: number;
        status: string;
        id_petugas: string | null;
      }>("SELECT id_alat, jumlah_pinjam, status, id_petugas FROM peminjaman WHERE id_peminjaman = $1 FOR UPDATE", [
        id,
      ]);
      const p = pRes.rows[0];
      if (!p) throw new Error("Data peminjaman tidak ditemukan.");

      const oldStatus = p.status;
      let idPetugas = p.id_petugas ? Number(p.id_petugas) : null;

      if (oldStatus === "Disetujui" && (newStatus === "Pending" || newStatus === "Ditolak")) {
        await client.query(
          "UPDATE alat SET stok_tersedia = stok_tersedia + $1, updated_at = NOW() WHERE id_alat = $2",
          [p.jumlah_pinjam, Number(p.id_alat)]
        );
      }

      if ((oldStatus === "Pending" || oldStatus === "Ditolak") && newStatus === "Disetujui") {
        const aRes = await client.query<{ stok_tersedia: number }>(
          "SELECT stok_tersedia FROM alat WHERE id_alat = $1 FOR UPDATE",
          [Number(p.id_alat)]
        );
        if (!aRes.rows[0] || aRes.rows[0].stok_tersedia < p.jumlah_pinjam) {
          throw new Error("Stok alat tidak mencukupi untuk menyetujui peminjaman ini.");
        }
        idPetugas = admin.id_user;
        // Jika dari Ditolak -> Disetujui (trigger hanya jalan untuk Pending -> Disetujui), kurangi manual
        if (oldStatus === "Ditolak") {
          await client.query(
            "UPDATE alat SET stok_tersedia = stok_tersedia - $1, updated_at = NOW() WHERE id_alat = $2",
            [p.jumlah_pinjam, Number(p.id_alat)]
          );
        }
      }

      await client.query(
        `UPDATE peminjaman SET tgl_pinjam = $1, tgl_rencana_kembali = $2, status = $3, id_petugas = $4, keperluan = $5, updated_at = NOW()
         WHERE id_peminjaman = $6`,
        [tgl_pinjam, tgl_rencana_kembali, newStatus, idPetugas, keperluan, id]
      );

      await logActivity(
        "Koreksi Peminjaman (Admin)",
        `Admin memperbarui peminjaman ID #${id} dari status '${oldStatus}' menjadi '${newStatus}'.`,
        admin.id_user,
        client
      );
    });

    await setFlash("success", `Data peminjaman ID #${id} berhasil diperbarui.`);
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal memperbarui peminjaman.");
    redirect(`/admin/peminjaman/${id}/edit`);
  }

  revalidatePath("/admin/peminjaman");
  redirect("/admin/peminjaman");
}

export async function deletePeminjamanAdminAction(id: number): Promise<void> {
  const admin = await requireRole("admin");
  try {
    await withTransaction(async (client) => {
      const pRes = await client.query<{ id_alat: string; jumlah_pinjam: number; status: string }>(
        "SELECT id_alat, jumlah_pinjam, status FROM peminjaman WHERE id_peminjaman = $1 FOR UPDATE",
        [id]
      );
      const p = pRes.rows[0];
      if (!p) return;

      if (p.status === "Disetujui") {
        await client.query(
          "UPDATE alat SET stok_tersedia = stok_tersedia + $1, updated_at = NOW() WHERE id_alat = $2",
          [p.jumlah_pinjam, Number(p.id_alat)]
        );
      }

      await client.query("DELETE FROM peminjaman WHERE id_peminjaman = $1", [id]);
      await logActivity(
        "Hapus Peminjaman (Admin)",
        `Admin menghapus transaksi peminjaman ID #${id}.`,
        admin.id_user,
        client
      );
    });
    await setFlash("success", `Data peminjaman ID #${id} berhasil dihapus.`);
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal menghapus peminjaman.");
  }

  revalidatePath("/admin/peminjaman");
  redirect("/admin/peminjaman");
}

// ============================================================================
// ADMIN: CRUD PENGEMBALIAN
// ============================================================================

export async function createPengembalianAdminAction(formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const id_peminjaman = intVal(formData, "id_peminjaman");
  const tgl_kembali_aktual = str(formData, "tgl_kembali_aktual");
  const kondisi_kembali = str(formData, "kondisi_kembali");
  const catatan = str(formData, "catatan");

  if (!id_peminjaman || !tgl_kembali_aktual || !["Baik", "Rusak Ringan", "Rusak Berat"].includes(kondisi_kembali)) {
    await setFlash("error", "Mohon lengkapi data pengembalian dengan benar.");
    redirect("/admin/pengembalian/create");
  }

  try {
    await withTransaction(async (client) => {
      const pRes = await client.query<{ status: string }>(
        "SELECT status FROM peminjaman WHERE id_peminjaman = $1 FOR UPDATE",
        [id_peminjaman]
      );
      if (!pRes.rows[0] || pRes.rows[0].status !== "Disetujui") {
        throw new Error("Hanya peminjaman berstatus Disetujui yang dapat dikembalikan.");
      }

      await client.query("CALL sp_proses_pengembalian($1, $2, $3, $4)", [
        id_peminjaman,
        tgl_kembali_aktual,
        kondisi_kembali,
        catatan,
      ]);

      await logActivity(
        "Proses Pengembalian (Admin)",
        `Admin memproses pengembalian peminjaman ID #${id_peminjaman} via Stored Procedure.`,
        admin.id_user,
        client
      );
    });
    await setFlash("success", "Transaksi pengembalian alat berhasil diproses dan stok alat telah diperbarui!");
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal memproses pengembalian.");
    redirect("/admin/pengembalian/create");
  }

  revalidatePath("/admin/pengembalian");
  redirect("/admin/pengembalian");
}

export async function updatePengembalianAdminAction(id: number, formData: FormData): Promise<void> {
  const admin = await requireRole("admin");
  const total_denda = Math.max(0, numVal(formData, "total_denda"));
  const kondisi_kembali = str(formData, "kondisi_kembali");
  const catatan = str(formData, "catatan") || null;

  if (!["Baik", "Rusak Ringan", "Rusak Berat"].includes(kondisi_kembali)) {
    await setFlash("error", "Kondisi kembali tidak valid.");
    redirect(`/admin/pengembalian/${id}/edit`);
  }

  await query(
    "UPDATE pengembalian SET total_denda = $1, kondisi_kembali = $2, catatan = $3, updated_at = NOW() WHERE id_pengembalian = $4",
    [total_denda, kondisi_kembali, catatan, id]
  );

  await logActivity(
    "Koreksi Pengembalian (Admin)",
    `Admin memperbarui data pengembalian ID #${id} (Total Denda: Rp ${Math.round(total_denda).toLocaleString("id-ID")}).`,
    admin.id_user
  );
  await setFlash("success", "Data pengembalian berhasil diperbarui.");
  revalidatePath("/admin/pengembalian");
  redirect("/admin/pengembalian");
}

export async function deletePengembalianAdminAction(id: number): Promise<void> {
  const admin = await requireRole("admin");
  try {
    await withTransaction(async (client) => {
      const res = await client.query<{ id_peminjaman: string; id_alat: string; jumlah_pinjam: number }>(
        `SELECT pg.id_peminjaman, pm.id_alat, pm.jumlah_pinjam
         FROM pengembalian pg
         JOIN peminjaman pm ON pm.id_peminjaman = pg.id_peminjaman
         WHERE pg.id_pengembalian = $1 FOR UPDATE`,
        [id]
      );
      const row = res.rows[0];
      if (!row) return;

      await client.query(
        "UPDATE peminjaman SET status = 'Disetujui', updated_at = NOW() WHERE id_peminjaman = $1",
        [Number(row.id_peminjaman)]
      );
      await client.query(
        "UPDATE alat SET stok_tersedia = GREATEST(stok_tersedia - $1, 0), updated_at = NOW() WHERE id_alat = $2",
        [row.jumlah_pinjam, Number(row.id_alat)]
      );
      await client.query("DELETE FROM pengembalian WHERE id_pengembalian = $1", [id]);

      await logActivity(
        "Hapus Pengembalian (Admin)",
        `Admin menghapus transaksi pengembalian ID #${id}.`,
        admin.id_user,
        client
      );
    });
    await setFlash("success", "Data pengembalian berhasil dihapus.");
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal menghapus data pengembalian.");
  }

  revalidatePath("/admin/pengembalian");
  redirect("/admin/pengembalian");
}

// ============================================================================
// PETUGAS: PERSETUJUAN & PENGEMBALIAN
// ============================================================================

export async function setujuiPeminjamanAction(id: number, returnTo = "/petugas/persetujuan"): Promise<void> {
  const petugas = await requireRole("petugas");

  try {
    await withTransaction(async (client) => {
      const pRes = await client.query<{ id_alat: string; jumlah_pinjam: number; status: string }>(
        "SELECT id_alat, jumlah_pinjam, status FROM peminjaman WHERE id_peminjaman = $1 FOR UPDATE",
        [id]
      );
      const p = pRes.rows[0];
      if (!p || p.status !== "Pending") {
        throw new Error("Pengajuan ini sudah pernah diproses sebelumnya.");
      }

      const aRes = await client.query<{ nama_alat: string; stok_tersedia: number }>(
        "SELECT nama_alat, stok_tersedia FROM alat WHERE id_alat = $1 FOR UPDATE",
        [Number(p.id_alat)]
      );
      const alat = aRes.rows[0];
      if (!alat || alat.stok_tersedia < p.jumlah_pinjam) {
        throw new Error(
          `Stok alat '${alat?.nama_alat ?? ""}' tidak mencukupi (Tersedia: ${alat?.stok_tersedia ?? 0}, Diminta: ${p.jumlah_pinjam}).`
        );
      }

      // Memicu Trigger PostgreSQL trg_after_approve_peminjaman (potong stok & catat log otomatis)
      await client.query(
        "UPDATE peminjaman SET status = 'Disetujui', id_petugas = $1, updated_at = NOW() WHERE id_peminjaman = $2",
        [petugas.id_user, id]
      );
    });

    await setFlash(
      "success",
      `Peminjaman ID #${id} berhasil disetujui! Stok alat telah otomatis diperbarui oleh sistem.`
    );
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal menyetujui peminjaman.");
  }

  revalidatePath("/petugas/persetujuan");
  revalidatePath("/petugas/dashboard");
  redirect(returnTo);
}

export async function tolakPeminjamanAction(id: number, formData: FormData): Promise<void> {
  const petugas = await requireRole("petugas");
  const alasan = str(formData, "alasan");

  try {
    await withTransaction(async (client) => {
      const pRes = await client.query<{ id_user: string; status: string; keperluan: string | null }>(
        "SELECT id_user, status, keperluan FROM peminjaman WHERE id_peminjaman = $1 FOR UPDATE",
        [id]
      );
      const p = pRes.rows[0];
      if (!p || p.status !== "Pending") {
        throw new Error("Pengajuan ini sudah pernah diproses sebelumnya.");
      }

      const nextKeperluan = alasan
        ? `${p.keperluan ?? ""} [DITOLAK: ${alasan}]`.trim()
        : p.keperluan;

      await client.query(
        "UPDATE peminjaman SET status = 'Ditolak', id_petugas = $1, keperluan = $2, updated_at = NOW() WHERE id_peminjaman = $3",
        [petugas.id_user, nextKeperluan, id]
      );

      await logActivity(
        "Tolak Peminjaman",
        `Petugas menolak peminjaman ID #${id} dari user ID #${p.id_user}.${alasan ? ` Alasan: ${alasan}` : ""}`,
        petugas.id_user,
        client
      );
    });

    await setFlash("success", `Peminjaman ID #${id} telah ditolak.`);
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal menolak peminjaman.");
  }

  revalidatePath("/petugas/persetujuan");
  revalidatePath("/petugas/dashboard");
  redirect("/petugas/persetujuan");
}

export async function prosesPengembalianPetugasAction(formData: FormData): Promise<void> {
  await requireRole("petugas");
  const id_peminjaman = intVal(formData, "id_peminjaman");
  const tgl_kembali_aktual = str(formData, "tgl_kembali_aktual");
  const kondisi_kembali = str(formData, "kondisi_kembali");
  const catatan = str(formData, "catatan");

  if (!id_peminjaman || !tgl_kembali_aktual || !["Baik", "Rusak Ringan", "Rusak Berat"].includes(kondisi_kembali)) {
    await setFlash("error", "Lengkapi seluruh formulir pemeriksaan fisik pengembalian.");
    redirect(`/petugas/pengembalian/${id_peminjaman}/proses`);
  }

  try {
    await withTransaction(async (client) => {
      const pRes = await client.query<{ status: string }>(
        "SELECT status FROM peminjaman WHERE id_peminjaman = $1 FOR UPDATE",
        [id_peminjaman]
      );
      if (!pRes.rows[0] || pRes.rows[0].status !== "Disetujui") {
        throw new Error("Status peminjaman ini bukan Disetujui atau sudah dikembalikan.");
      }

      // Panggil Stored Procedure PostgreSQL sp_proses_pengembalian
      await client.query("CALL sp_proses_pengembalian($1, $2, $3, $4)", [
        id_peminjaman,
        tgl_kembali_aktual,
        kondisi_kembali,
        catatan,
      ]);
    });

    await setFlash(
      "success",
      "Pengembalian fisik alat berhasil diselesaikan! Stok alat telah dikembalikan dan status transaksi selesai."
    );
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal memproses pengembalian alat.");
    redirect(`/petugas/pengembalian/${id_peminjaman}/proses`);
  }

  revalidatePath("/petugas/pengembalian");
  revalidatePath("/petugas/dashboard");
  redirect("/petugas/pengembalian");
}

// ============================================================================
// PEMINJAM: AJUKAN PINJAMAN & KONFIRMASI PENGEMBALIAN
// ============================================================================

export async function ajukanPeminjamanAction(formData: FormData): Promise<void> {
  const user = await requireRole("peminjam");
  const id_alat = intVal(formData, "id_alat");
  const jumlah_pinjam = intVal(formData, "jumlah_pinjam", 1);
  const tgl_pinjam = str(formData, "tgl_pinjam");
  const tgl_rencana_kembali = str(formData, "tgl_rencana_kembali");
  const keperluan = str(formData, "keperluan").slice(0, 500) || null;

  if (!id_alat) {
    await setFlash("error", "Silakan pilih alat yang ingin dipinjam.");
    redirect("/peminjam/pinjam/tambah");
  }
  if (jumlah_pinjam < 1 || !tgl_pinjam || !tgl_rencana_kembali) {
    await setFlash("error", "Mohon isi jumlah unit dan tanggal peminjaman dengan lengkap.");
    redirect(`/peminjam/pinjam/tambah?id_alat=${id_alat}`);
  }
  if (tgl_rencana_kembali < tgl_pinjam) {
    await setFlash("error", "Tanggal rencana kembali tidak boleh sebelum tanggal pinjam.");
    redirect(`/peminjam/pinjam/tambah?id_alat=${id_alat}`);
  }

  let namaAlat = "";
  try {
    await withTransaction(async (client) => {
      const aRes = await client.query<{ nama_alat: string; stok_tersedia: number }>(
        "SELECT nama_alat, stok_tersedia FROM alat WHERE id_alat = $1 FOR UPDATE",
        [id_alat]
      );
      const alat = aRes.rows[0];
      if (!alat) throw new Error("Data alat tidak ditemukan.");
      if (alat.stok_tersedia < jumlah_pinjam) {
        throw new Error(
          `Maaf, stok alat '${alat.nama_alat}' saat ini tidak mencukupi (Tersedia: ${alat.stok_tersedia}).`
        );
      }

      namaAlat = alat.nama_alat;
      const ins = await client.query<{ id_peminjaman: string }>(
        `INSERT INTO peminjaman (id_user, id_petugas, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, status, keperluan, created_at, updated_at)
         VALUES ($1, NULL, $2, $3, $4, $5, 'Pending', $6, NOW(), NOW()) RETURNING id_peminjaman`,
        [user.id_user, id_alat, jumlah_pinjam, tgl_pinjam, tgl_rencana_kembali, keperluan]
      );

      await logActivity(
        "Pengajuan Peminjaman",
        `Peminjam ${user.nama_lengkap} mengajukan pinjaman alat '${alat.nama_alat}' sebanyak ${jumlah_pinjam} unit (ID #${ins.rows[0].id_peminjaman}).`,
        user.id_user,
        client
      );
    });

    await setFlash(
      "success",
      `Pengajuan peminjaman alat '${namaAlat}' berhasil dikirim! Mohon menunggu verifikasi dari Petugas Sarpras.`
    );
  } catch (err) {
    await setFlash("error", err instanceof Error ? err.message : "Gagal mengirim pengajuan peminjaman.");
    redirect(`/peminjam/pinjam/tambah?id_alat=${id_alat}`);
  }

  revalidatePath("/peminjam/pinjam");
  revalidatePath("/peminjam/dashboard");
  redirect("/peminjam/pinjam");
}

export async function konfirmasiPengembalianAction(id: number, formData: FormData): Promise<void> {
  const user = await requireRole("peminjam");
  const catatan = str(formData, "catatan");

  const res = await query<{ nama_alat: string }>(
    `SELECT a.nama_alat
     FROM peminjaman p
     JOIN alat a ON a.id_alat = p.id_alat
     WHERE p.id_peminjaman = $1 AND p.id_user = $2 AND p.status = 'Disetujui'
     LIMIT 1`,
    [id, user.id_user]
  );

  const row = res.rows[0];
  if (!row) {
    await setFlash("error", "Data pinjaman aktif tidak ditemukan.");
    redirect("/peminjam/kembali");
  }

  await logActivity(
    "Konfirmasi Pengembalian Peminjam",
    `Peminjam ${user.nama_lengkap} mengonfirmasi pengembalian untuk pinjaman ID #${id} (${row.nama_alat}).${catatan ? ` Catatan: ${catatan}` : ""}`,
    user.id_user
  );

  await setFlash(
    "success",
    `Konfirmasi pengembalian alat '${row.nama_alat}' telah dicatat! Silakan temui Petugas Sarpras untuk verifikasi kondisi fisik alat dan penyelesaian administrasi.`
  );
  revalidatePath("/peminjam/kembali");
  redirect("/peminjam/kembali");
}
