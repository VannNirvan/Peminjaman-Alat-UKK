import Link from "next/link";
import { createKategoriAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminKategoriCreatePage() {
  const user = await requireRole("admin");
  const flash = await getFlash();

  return (
    <AppShell user={user} title="Tambah Kategori Alat" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "1rem" }}>Tambah Kategori Baru</h2>
        <form action={createKategoriAction} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div>
            <label htmlFor="nama_kategori" className="field-label">Nama Kategori</label>
            <input id="nama_kategori" name="nama_kategori" type="text" required maxLength={100} className="input-control" placeholder="Contoh: Jaringan & Telekomunikasi" />
          </div>
          <div>
            <label htmlFor="deskripsi" className="field-label">Deskripsi (Opsional)</label>
            <textarea id="deskripsi" name="deskripsi" className="textarea-control" placeholder="Penjelasan singkat jenis peralatan pada kategori ini" />
          </div>
          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Kategori</button>
            <Link href="/admin/kategori" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
