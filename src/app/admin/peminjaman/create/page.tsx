import Link from "next/link";
import { createPeminjamanAdminAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader, todayIsoDate } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminPeminjamanCreatePage() {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const today = todayIsoDate();

  const [peminjamRes, alatRes] = await Promise.all([
    query<{ id_user: string; nama_lengkap: string; username: string }>(
      "SELECT id_user, nama_lengkap, username FROM users WHERE role = 'peminjam' ORDER BY nama_lengkap ASC"
    ),
    query<{ id_alat: string; kode_alat: string; nama_alat: string; stok_tersedia: number }>(
      "SELECT id_alat, kode_alat, nama_alat, stok_tersedia FROM alat WHERE stok_tersedia > 0 ORDER BY nama_alat ASC"
    ),
  ]);

  return (
    <AppShell user={user} title="Input Peminjaman Manual" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "1rem" }}>Catat Transaksi Peminjaman Baru</h2>
        <form action={createPeminjamanAdminAction} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div className="form-grid-2">
            <div>
              <label htmlFor="id_user" className="field-label">Peminjam (Siswa / Guru)</label>
              <select id="id_user" name="id_user" required className="select-control">
                <option value="">-- Pilih Peminjam --</option>
                {peminjamRes.rows.map((u) => (
                  <option key={u.id_user} value={u.id_user}>
                    {u.nama_lengkap} (@{u.username})
                  </option>
                ))}
              </select>
            </div>
            <div>
              <label htmlFor="id_alat" className="field-label">Peralatan Inventaris</label>
              <select id="id_alat" name="id_alat" required className="select-control">
                <option value="">-- Pilih Alat Tersedia --</option>
                {alatRes.rows.map((a) => (
                  <option key={a.id_alat} value={a.id_alat}>
                    {a.nama_alat} (Stok: {a.stok_tersedia})
                  </option>
                ))}
              </select>
            </div>
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="jumlah_pinjam" className="field-label">Jumlah Unit</label>
              <input id="jumlah_pinjam" name="jumlah_pinjam" type="number" min={1} defaultValue={1} required className="input-control" />
            </div>
            <div>
              <label htmlFor="status" className="field-label">Status Awal</label>
              <select id="status" name="status" required defaultValue="Disetujui" className="select-control">
                <option value="Disetujui">Disetujui Langsung (Potong Stok Otomatis)</option>
                <option value="Pending">Pending (Menunggu Persetujuan)</option>
              </select>
            </div>
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="tgl_pinjam" className="field-label">Tanggal Pinjam</label>
              <input id="tgl_pinjam" name="tgl_pinjam" type="date" defaultValue={today} required className="input-control" />
            </div>
            <div>
              <label htmlFor="tgl_rencana_kembali" className="field-label">Rencana Tanggal Kembali</label>
              <input id="tgl_rencana_kembali" name="tgl_rencana_kembali" type="date" defaultValue={today} required className="input-control" />
            </div>
          </div>

          <div>
            <label htmlFor="keperluan" className="field-label">Keperluan Kegiatan</label>
            <textarea id="keperluan" name="keperluan" className="textarea-control" placeholder="Contoh: Praktikum jaringan komputer kelas XI TKJ" />
          </div>

          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Transaksi</button>
            <Link href="/admin/peminjaman" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
