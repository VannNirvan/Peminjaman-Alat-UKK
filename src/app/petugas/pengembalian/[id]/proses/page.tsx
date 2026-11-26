import Link from "next/link";
import { notFound } from "next/navigation";
import { prosesPengembalianPetugasAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import {
  diffDaysFromToday,
  formatDateId,
  formatRupiah,
  formatTodayHeader,
  todayIsoDate,
  toIsoDateString,
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PetugasPengembalianProsesPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const user = await requireRole("petugas");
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
    nama_lengkap: string;
    username: string;
    nama_alat: string;
    kode_alat: string;
    denda_per_hari: string;
  }>(
    `SELECT p.*, u.nama_lengkap, u.username, a.nama_alat, a.kode_alat, a.denda_per_hari
     FROM peminjaman p
     JOIN users u ON u.id_user = p.id_user
     JOIN alat a ON a.id_alat = p.id_alat
     WHERE p.id_peminjaman = $1 LIMIT 1`,
    [idNum]
  );

  const p = res.rows[0];
  if (!p) notFound();

  const today = todayIsoDate();
  const tglRencanaIso = toIsoDateString(p.tgl_rencana_kembali);

  const fineRes = await query<{ total_denda: string }>(
    "SELECT fn_hitung_denda($1::date, $2::date, $3::numeric, $4::int)::text AS total_denda",
    [tglRencanaIso, today, Number(p.denda_per_hari), p.jumlah_pinjam]
  );
  const estimasiDenda = Number(fineRes.rows[0]?.total_denda ?? 0);
  const diff = diffDaysFromToday(tglRencanaIso);
  const terlambatHari = diff < 0 ? Math.abs(diff) : 0;

  return (
    <AppShell user={user} title={`Proses Pengembalian #${idNum}`} todayLabel={formatTodayHeader()} flash={flash}>
      <div className="form-panel">
        <h2 style={{ fontSize: "1.25rem", marginBottom: "0.35rem" }}>Pemeriksaan Fisik &amp; Penyelesaian Pengembalian</h2>
        <p style={{ fontSize: "0.88rem", color: "var(--text-muted)", marginBottom: "1.2rem" }}>
          Transaksi #{idNum} atas nama <strong>{p.nama_lengkap}</strong> ({p.nama_alat}, {p.jumlah_pinjam} unit).
        </p>

        <div
          style={{
            backgroundColor: terlambatHari > 0 ? "#FEF2F2" : "#ECFDF5",
            border: `1px solid ${terlambatHari > 0 ? "#FECACA" : "#A7F3D0"}`,
            borderRadius: 14,
            padding: "1rem 1.15rem",
            marginBottom: "1.25rem",
            display: "flex",
            justifyContent: "space-between",
            alignItems: "center",
            flexWrap: "wrap",
            gap: "0.75rem",
          }}
        >
          <div>
            <div style={{ fontWeight: 800, color: terlambatHari > 0 ? "#991B1B" : "#065F46" }}>
              {terlambatHari > 0 ? `Terlambat ${terlambatHari} Hari` : "Pengembalian Tepat Waktu"}
            </div>
            <div style={{ fontSize: "0.84rem", color: "var(--text-secondary)" }}>
              Batas rencana kembali: {formatDateId(tglRencanaIso)} | Tarif denda: {formatRupiah(p.denda_per_hari)}/unit/hari
            </div>
          </div>
          <div className="font-mono" style={{ fontSize: "1.35rem", fontWeight: 800, color: terlambatHari > 0 ? "#991B1B" : "#065F46" }}>
            {formatRupiah(estimasiDenda)}
          </div>
        </div>

        <form action={prosesPengembalianPetugasAction} style={{ display: "grid", gridTemplateColumns: "minmax(0, 1fr)", gap: "1rem" }}>
          <input type="hidden" name="id_peminjaman" value={idNum} />

          <div className="form-grid-2">
            <div>
              <label htmlFor="tgl_kembali_aktual" className="field-label">Tanggal Kembali Aktual</label>
              <input id="tgl_kembali_aktual" name="tgl_kembali_aktual" type="date" defaultValue={today} required className="input-control" />
            </div>
            <div>
              <label htmlFor="kondisi_kembali" className="field-label">Kondisi Fisik Barang</label>
              <select id="kondisi_kembali" name="kondisi_kembali" required defaultValue="Baik" className="select-control">
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
              </select>
            </div>
          </div>

          <div>
            <label htmlFor="catatan" className="field-label">Catatan Pemeriksaan Petugas</label>
            <textarea id="catatan" name="catatan" className="textarea-control" placeholder="Contoh: Kelengkapan kabel, lensa, atau pembayaran denda tunai lunas." />
          </div>

          <div style={{ display: "flex", gap: "0.7rem" }}>
            <button type="submit" className="btn-approve-row" style={{ minHeight: 44, padding: "0.55rem 1.2rem", fontSize: "0.9rem" }}>
              Konfirmasi Terima &amp; Pulihkan Stok
            </button>
            <Link href="/petugas/pengembalian" className="btn-outline-action">Kembali</Link>
          </div>
        </form>
      </div>
    </AppShell>
  );
}
