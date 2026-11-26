import Link from "next/link";
import { createUserAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminUsersCreatePage() {
  const user = await requireRole("admin");
  const flash = await getFlash();

  return (
    <AppShell user={user} title="Tambah Pengguna Baru" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "1rem" }}>Daftarkan Akun Pengguna</h2>
        <form action={createUserAction} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div>
            <label htmlFor="nama_lengkap" className="field-label">Nama Lengkap</label>
            <input id="nama_lengkap" name="nama_lengkap" type="text" required maxLength={100} className="input-control" placeholder="Contoh: Budi Santoso (XII RPL 1)" />
          </div>
          <div className="form-grid-2">
            <div>
              <label htmlFor="username" className="field-label">Username</label>
              <input id="username" name="username" type="text" required maxLength={50} className="input-control" placeholder="contoh: budi.rpl" />
            </div>
            <div>
              <label htmlFor="role" className="field-label">Peran Hak Akses</label>
              <select id="role" name="role" required defaultValue="peminjam" className="select-control">
                <option value="peminjam">Peminjam (Siswa / Guru)</option>
                <option value="petugas">Petugas Sarpras</option>
                <option value="admin">Administrator</option>
              </select>
            </div>
          </div>
          <div>
            <label htmlFor="password" className="field-label">Kata Sandi (minimal 6 karakter)</label>
            <input id="password" name="password" type="password" required minLength={6} className="input-control" />
          </div>
          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Pengguna</button>
            <Link href="/admin/users" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
