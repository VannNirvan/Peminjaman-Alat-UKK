import Link from "next/link";
import { notFound } from "next/navigation";
import { updatePengembalianAdminAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminPengembalianEditPage({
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
    id_pengembalian: string;
    total_denda: string;
    kondisi_kembali: string;
    catatan: string | null;
    nama_lengkap: string | null;
    nama_alat: string | null;
  }>(
    `SELECT pg.*, u.nama_lengkap, a.nama_alat
     FROM pengembalian pg
     LEFT JOIN peminjaman pm ON pm.id_peminjaman = pg.id_peminjaman
     LEFT JOIN users u ON u.id_user = pm.id_user
     LEFT JOIN alat a ON a.id_alat = pm.id_alat
     WHERE pg.id_pengembalian = $1 LIMIT 1`,
    [idNum]
  );

  const row = res.rows[0];
  if (!row) notFound();

  return (
    <AppShell user={user} title={`Edit Pengembalian #${idNum}`} todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "0.35rem" }}>Koreksi Pengembalian #{idNum}</h2>
        <p style={{ fontSize: "0.88rem", color: "var(--text-muted)", marginBottom: "1.2rem" }}>
          Peminjam: <strong>{row.nama_lengkap}</strong> | Alat: <strong>{row.nama_alat}</strong>
        </p>

        <form action={updatePengembalianAdminAction.bind(null, idNum)} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div className="form-grid-2">
            <div>
              <label htmlFor="total_denda" className="field-label">Total Denda (Rp)</label>
              <input id="total_denda" name="total_denda" type="number" min={0} step={500} defaultValue={Number(row.total_denda)} required className="input-control" />
            </div>
            <div>
              <label htmlFor="kondisi_kembali" className="field-label">Kondisi Kembali</label>
              <select id="kondisi_kembali" name="kondisi_kembali" defaultValue={row.kondisi_kembali} required className="select-control">
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
              </select>
            </div>
          </div>
          <div>
            <label htmlFor="catatan" className="field-label">Catatan</label>
            <textarea id="catatan" name="catatan" defaultValue={row.catatan ?? ""} className="textarea-control" />
          </div>
          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Perubahan</button>
            <Link href="/admin/pengembalian" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
