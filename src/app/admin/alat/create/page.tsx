import Link from "next/link";
import { createAlatAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminAlatCreatePage() {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const katRes = await query<{ id_kategori: string; nama_kategori: string }>(
    "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC"
  );

  return (
    <AppShell user={user} title="Tambah Alat Baru" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <div style={{ marginBottom: "1.35rem" }}>
          <h2 style={{ fontSize: "1.25rem", marginBottom: "0.25rem" }}>Formulir Tambah Alat Inventaris</h2>
          <p style={{ fontSize: "0.88rem", color: "var(--text-muted)" }}>
            Isi kode inventaris unik, nama barang, kategori, jumlah stok, kondisi, dan denda keterlambatan harian.
          </p>
        </div>

        <form action={createAlatAction} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div className="form-grid-2">
            <div>
              <label htmlFor="kode_alat" className="field-label">Kode Alat</label>
              <input id="kode_alat" name="kode_alat" type="text" required maxLength={30} placeholder="Contoh: ALT-SKL-015" className="input-control" />
            </div>
            <div>
              <label htmlFor="id_kategori" className="field-label">Kategori Ruang</label>
              <select id="id_kategori" name="id_kategori" required className="select-control">
                <option value="">-- Pilih Kategori --</option>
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
            <input id="nama_alat" name="nama_alat" type="text" required maxLength={150} placeholder="Contoh: Proyektor Epson EB-X500" className="input-control" />
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="stok_total" className="field-label">Stok Total (Unit)</label>
              <input id="stok_total" name="stok_total" type="number" min={1} defaultValue={1} required className="input-control" />
            </div>
            <div>
              <label htmlFor="stok_tersedia" className="field-label">Stok Tersedia (Unit)</label>
              <input id="stok_tersedia" name="stok_tersedia" type="number" min={0} defaultValue={1} required className="input-control" />
            </div>
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="denda_per_hari" className="field-label">Denda Keterlambatan / Hari (Rp)</label>
              <input id="denda_per_hari" name="denda_per_hari" type="number" min={0} step={500} defaultValue={5000} required className="input-control" />
            </div>
            <div>
              <label htmlFor="kondisi" className="field-label">Kondisi Fisik</label>
              <select id="kondisi" name="kondisi" required className="select-control" defaultValue="Baik">
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
              </select>
            </div>
          </div>

          <div style={{ display: "flex", gap: "0.7rem", marginTop: "0.5rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Alat</button>
            <Link href="/admin/alat" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
