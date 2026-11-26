import Link from "next/link";
import { createPengembalianAdminAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatDateId, formatTodayHeader, todayIsoDate } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminPengembalianCreatePage({
  searchParams,
}: {
  searchParams: Promise<{ id_peminjaman?: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const params = await searchParams;
  const selectedId = params.id_peminjaman ?? "";
  const today = todayIsoDate();

  const aktifRes = await query<{
    id_peminjaman: string;
    jumlah_pinjam: number;
    tgl_rencana_kembali: string;
    nama_lengkap: string;
    nama_alat: string;
  }>(`
    SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_rencana_kembali, u.nama_lengkap, a.nama_alat
    FROM peminjaman p
    JOIN users u ON u.id_user = p.id_user
    JOIN alat a ON a.id_alat = p.id_alat
    LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
    WHERE p.status = 'Disetujui' AND pg.id_pengembalian IS NULL
    ORDER BY p.tgl_rencana_kembali ASC
  `);

  return (
    <AppShell user={user} title="Catat Pengembalian Alat" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "0.35rem" }}>Proses Pengembalian via Stored Procedure</h2>
        <p style={{ fontSize: "0.88rem", color: "var(--text-muted)", marginBottom: "1.2rem" }}>
          Sistem akan menghitung denda otomatis menggunakan <code>fn_hitung_denda</code> dan memulihkan stok unit melalui Trigger PostgreSQL.
        </p>

        <form action={createPengembalianAdminAction} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <div>
            <label htmlFor="id_peminjaman" className="field-label">Pilih Transaksi Peminjaman Aktif</label>
            <select id="id_peminjaman" name="id_peminjaman" required defaultValue={selectedId} className="select-control">
              <option value="">-- Pilih Pinjaman yang Dikembalikan --</option>
              {aktifRes.rows.map((row) => (
                <option key={row.id_peminjaman} value={row.id_peminjaman}>
                  #{row.id_peminjaman} - {row.nama_lengkap} | {row.nama_alat} ({row.jumlah_pinjam} unit, batas {formatDateId(row.tgl_rencana_kembali)})
                </option>
              ))}
            </select>
          </div>

          <div className="form-grid-2">
            <div>
              <label htmlFor="tgl_kembali_aktual" className="field-label">Tanggal Kembali Aktual</label>
              <input id="tgl_kembali_aktual" name="tgl_kembali_aktual" type="date" defaultValue={today} required className="input-control" />
            </div>
            <div>
              <label htmlFor="kondisi_kembali" className="field-label">Kondisi Fisik Saat Kembali</label>
              <select id="kondisi_kembali" name="kondisi_kembali" required defaultValue="Baik" className="select-control">
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
              </select>
            </div>
          </div>

          <div>
            <label htmlFor="catatan" className="field-label">Catatan Pemeriksaan Fisik</label>
            <textarea id="catatan" name="catatan" className="textarea-control" placeholder="Contoh: Barang lengkap, bersih, dan berfungsi normal." />
          </div>

          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-primary-action">Selesaikan Pengembalian</button>
            <Link href="/admin/pengembalian" className="btn-outline-action">Batal</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
