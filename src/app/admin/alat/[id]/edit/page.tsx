import Link from "next/link";
import { notFound } from "next/navigation";
import { updateAlatAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminAlatEditPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const { id } = await params;
  const idNum = Number(id);
  if (!Number.isFinite(idNum)) notFound();

  const [alatRes, katRes] = await Promise.all([
    query<{
      id_alat: string;
      id_kategori: string;
      kode_alat: string;
      nama_alat: string;
      stok_total: number;
      stok_tersedia: number;
      denda_per_hari: string;
      kondisi: string;
    }>("SELECT * FROM alat WHERE id_alat = $1 LIMIT 1", [idNum]),
    query<{ id_kategori: string; nama_kategori: string }>(
      "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC"
    ),
  ]);

  const alat = alatRes.rows[0];
  if (!alat) notFound();

  return (
    <AppShell user={user} title="Edit Data Alat" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <div style={{ marginBottom: "1.35rem" }}>
          <h2 style={{ fontSize: "1.25rem", marginBottom: "0.25rem" }}>Edit Inventaris: {alat.nama_alat}</h2>
          <p style={{ fontSize: "0.88rem", color: "var(--text-muted)" }}>
            Perbarui informasi kode, kategori, stok, kondisi fisik, atau tarif denda harian.
          </p>
        </div>

        <form action={updateAlatAction.bind(null, idNum)} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div className="form-grid-2">
            <div>
              <label htmlFor="kode_alat" className="field-label">Kode Alat</label>
              <input id="kode_alat" name="kode_alat" type="text" required maxLength={30} defaultValue={alat.kode_alat} className="input-control" />
            </div>
            <div>
              <label htmlFor="id_kategori" className="field-label">Kategori Ruang</label>
              <select id="id_kategori" name="id_kategori" required defaultValue={alat.id_kategori} className="select-control">
                {katRes.rows.map((k) => (
                  <option key={k.id_kategori} value={k.id_kategori}>
                    {k.nama_kategori}
                  </option>
                ))}
              </select>
            </div>
          </div>

          <div>
            <label htmlFor="nama_alat" className="field-label">Nama Lengkap Alat</label>
            <input id="nama_alat" name="nama_alat" type="text" required maxLength={150} defaultValue={alat.nama_alat} className="input-control" />
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="stok_total" className="field-label">Stok Total (Unit)</label>
              <input id="stok_total" name="stok_total" type="number" min={1} defaultValue={alat.stok_total} required className="input-control" />
            </div>
            <div>
              <label htmlFor="stok_tersedia" className="field-label">Stok Tersedia (Unit)</label>
              <input id="stok_tersedia" name="stok_tersedia" type="number" min={0} defaultValue={alat.stok_tersedia} required className="input-control" />
            </div>
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="denda_per_hari" className="field-label">Denda Keterlambatan / Hari (Rp)</label>
              <input id="denda_per_hari" name="denda_per_hari" type="number" min={0} step={500} defaultValue={Number(alat.denda_per_hari)} required className="input-control" />
            </div>
            <div>
              <label htmlFor="kondisi" className="field-label">Kondisi Fisik</label>
              <select id="kondisi" name="kondisi" required defaultValue={alat.kondisi} className="select-control">
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
              </select>
            </div>
          </div>

          <div style={{ display: "flex", gap: "0.7rem", marginTop: "0.5rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Perubahan</button>
            <Link href="/admin/alat" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
