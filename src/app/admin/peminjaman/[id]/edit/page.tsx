import Link from "next/link";
import { notFound } from "next/navigation";
import { updatePeminjamanAdminAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader, toIsoDateString } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminPeminjamanEditPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const { id } = await params;
  const idNum = Number(id);
  if (!Number.isFinite(idNum)) notFound();

  const res = await query<{
    id_peminjaman: string;
    jumlah_pinjam: number;
    tgl_pinjam: Date;
    tgl_rencana_kembali: Date;
    status: string;
    keperluan: string | null;
    nama_lengkap: string | null;
    nama_alat: string | null;
  }>(
    `SELECT p.*, u.nama_lengkap, a.nama_alat
     FROM peminjaman p
     LEFT JOIN users u ON u.id_user = p.id_user
     LEFT JOIN alat a ON a.id_alat = p.id_alat
     WHERE p.id_peminjaman = $1 LIMIT 1`,
    [idNum]
  );

  const p = res.rows[0];
  if (!p) notFound();

  return (
    <AppShell user={user} title={`Edit Peminjaman #${idNum}`} todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "0.35rem" }}>Koreksi Transaksi Peminjaman #{idNum}</h2>
        <p style={{ fontSize: "0.88rem", color: "var(--text-muted)", marginBottom: "1.2rem" }}>
          Peminjam: <strong>{p.nama_lengkap}</strong> | Alat: <strong>{p.nama_alat}</strong> ({p.jumlah_pinjam} unit)
        </p>

        <form action={updatePeminjamanAdminAction.bind(null, idNum)} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div className="form-grid-2">
            <div>
              <label htmlFor="tgl_pinjam" className="field-label">Tanggal Pinjam</label>
              <input id="tgl_pinjam" name="tgl_pinjam" type="date" defaultValue={toIsoDateString(p.tgl_pinjam)} required className="input-control" />
            </div>
            <div>
              <label htmlFor="tgl_rencana_kembali" className="field-label">Rencana Kembali</label>
              <input id="tgl_rencana_kembali" name="tgl_rencana_kembali" type="date" defaultValue={toIsoDateString(p.tgl_rencana_kembali)} required className="input-control" />
            </div>
          </div>

          <div>
            <label htmlFor="status" className="field-label">Status Peminjaman</label>
            <select id="status" name="status" defaultValue={p.status} required className="select-control">
              <option value="Pending">Pending</option>
              <option value="Disetujui">Disetujui</option>
              <option value="Ditolak">Ditolak</option>
              <option value="Dikembalikan">Dikembalikan</option>
            </select>
          </div>

          <div>
            <label htmlFor="keperluan" className="field-label">Keperluan / Catatan</label>
            <textarea id="keperluan" name="keperluan" defaultValue={p.keperluan ?? ""} className="textarea-control" />
          </div>

          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Perubahan</button>
            <Link href="/admin/peminjaman" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
