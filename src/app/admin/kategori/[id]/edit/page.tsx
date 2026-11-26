import Link from "next/link";
import { notFound } from "next/navigation";
import { updateKategoriAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminKategoriEditPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const { id } = await params;
  const idNum = Number(id);
  if (!Number.isFinite(idNum)) notFound();

  const res = await query<{ id_kategori: string; nama_kategori: string; deskripsi: string | null }>(
    "SELECT id_kategori, nama_kategori, deskripsi FROM kategori WHERE id_kategori = $1 LIMIT 1",
    [idNum]
  );
  const kat = res.rows[0];
  if (!kat) notFound();

  return (
    <AppShell user={user} title="Edit Kategori Alat" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "1rem" }}>Edit Kategori: {kat.nama_kategori}</h2>
        <form action={updateKategoriAction.bind(null, idNum)} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div>
            <label htmlFor="nama_kategori" className="field-label">Nama Kategori</label>
            <input id="nama_kategori" name="nama_kategori" type="text" required maxLength={100} defaultValue={kat.nama_kategori} className="input-control" />
          </div>
          <div>
            <label htmlFor="deskripsi" className="field-label">Deskripsi (Opsional)</label>
            <textarea id="deskripsi" name="deskripsi" defaultValue={kat.deskripsi ?? ""} className="textarea-control" />
          </div>
          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Simpan Perubahan</button>
            <Link href="/admin/kategori" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
