import Link from "next/link";
import { notFound } from "next/navigation";
import { updateUserAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminUsersEditPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const { id } = await params;
  const idNum = Number(id);
  if (!Number.isFinite(idNum)) notFound();

  const res = await query<{ id_user: string; nama_lengkap: string; username: string; role: string }>(
    "SELECT id_user, nama_lengkap, username, role FROM users WHERE id_user = $1 LIMIT 1",
    [idNum]
  );
  const target = res.rows[0];
  if (!target) notFound();

  return (
    <AppShell user={user} title="Edit Data Pengguna" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "1rem" }}>Edit Akun: {target.nama_lengkap}</h2>
        <form action={updateUserAction.bind(null, idNum)} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div>
            <label htmlFor="nama_lengkap" className="field-label">Nama Lengkap</label>
            <input id="nama_lengkap" name="nama_lengkap" type="text" required maxLength={100} defaultValue={target.nama_lengkap} className="input-control" />
          </div>
          <div className="form-grid-2">
            <div>
              <label htmlFor="username" className="field-label">Username</label>
              <input id="username" name="username" type="text" required maxLength={50} defaultValue={target.username} className="input-control" />
            </div>
            <div>
              <label htmlFor="role" className="field-label">Peran Hak Akses</label>
              <select id="role" name="role" required defaultValue={target.role} className="select-control">
                <option value="peminjam">Peminjam (Siswa / Guru)</option>
                <option value="petugas">Petugas Sarpras</option>
                <option value="admin">Administrator</option>
              </select>
            </div>
          </div>
          <div>
            <label htmlFor="password" className="field-label">Kata Sandi Baru (kosongkan jika tidak diganti)</label>
            <input id="password" name="password" type="password" minLength={6} className="input-control" placeholder="Biarkan kosong jika tetap" />
          </div>
          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Perubahan</button>
            <Link href="/admin/users" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
