import Link from "next/link";
import { ajukanPeminjamanAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatRupiah, formatTodayHeader, todayIsoDate } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PeminjamPinjamCreatePage({
  searchParams,
}: {
  searchParams: Promise<{ id_alat?: string }>;
}) {
  const user = await requireRole("peminjam");
  const flash = await getFlash();
  const params = await searchParams;
  const selectedId = params.id_alat ?? "";
  const today = todayIsoDate();

  const alatRes = await query<{
    id_alat: string;
    kode_alat: string;
    nama_alat: string;
    stok_tersedia: number;
    denda_per_hari: string;
  }>("SELECT id_alat, kode_alat, nama_alat, stok_tersedia, denda_per_hari FROM alat WHERE stok_tersedia > 0 ORDER BY nama_alat ASC");

  return (
    <AppShell user={user} title="Ajukan Peminjaman Alat" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "0.35rem" }}>Formulir Pengajuan Peminjaman Alat</h2>
        <p style={{ fontSize: "0.88rem", color: "var(--text-muted)", marginBottom: "1.2rem" }}>
          Pengajuan Anda akan berstatus <strong>Menunggu</strong> hingga diverifikasi oleh Petugas Sarpras.
        </p>

        <form action={ajukanPeminjamanAction} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div>
            <label htmlFor="id_alat" className="field-label">Pilih Alat Sekolah (Tersedia)</label>
            <select id="id_alat" name="id_alat" required defaultValue={selectedId} className="select-control">
              <option value="">-- Pilih Peralatan --</option>
              {alatRes.rows.map((a) => (
                <option key={a.id_alat} value={a.id_alat}>
                  {a.nama_alat} ({a.kode_alat}) - Stok: {a.stok_tersedia} | Denda: {formatRupiah(a.denda_per_hari)}/hari
                </option>
              ))}
            </select>
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="jumlah_pinjam" className="field-label">Jumlah Unit Dipinjam</label>
              <input id="jumlah_pinjam" name="jumlah_pinjam" type="number" min={1} defaultValue={1} required className="input-control" />
            </div>
            <div>
              <label htmlFor="tgl_pinjam" className="field-label">Tanggal Pinjam</label>
              <input id="tgl_pinjam" name="tgl_pinjam" type="date" defaultValue={today} required className="input-control" />
            </div>
          </div>

          <div>
            <label htmlFor="tgl_rencana_kembali" className="field-label">Rencana Tanggal Kembali</label>
            <input id="tgl_rencana_kembali" name="tgl_rencana_kembali" type="date" defaultValue={today} required className="input-control" />
          </div>

          <div>
            <label htmlFor="keperluan" className="field-label">Keperluan Kegiatan Belajar / Praktikum</label>
            <textarea
              id="keperluan"
              name="keperluan"
              maxLength={500}
              className="textarea-control"
              placeholder="Contoh: Presentasi proyek kelas XII RPL di ruang laboratorium"
            />
          </div>

          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Kirim Pengajuan Peminjaman</button>
            <Link href="/peminjam/alat" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
