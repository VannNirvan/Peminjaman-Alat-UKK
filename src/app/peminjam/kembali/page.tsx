import Link from "next/link";
import { konfirmasiPengembalianAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import {
  diffDaysFromToday,
  formatDateId,
  formatRupiah,
  formatTodayHeader,
  resolveImageUrl,
  todayIsoDate,
  toIsoDateString,
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PeminjamKembaliPage() {
  const user = await requireRole("peminjam");
  const flash = await getFlash();
  const today = todayIsoDate();

  const res = await query<{
    id_peminjaman: string;
    jumlah_pinjam: number;
    tgl_pinjam: Date;
    tgl_rencana_kembali: Date;
    nama_alat: string;
    denda_per_hari: string;
    nama_kategori: string | null;
    estimasi_denda: string;
  }>(
    `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali,
            a.nama_alat, a.denda_per_hari, k.nama_kategori,
            fn_hitung_denda(p.tgl_rencana_kembali, $2::date, a.denda_per_hari, p.jumlah_pinjam)::text AS estimasi_denda
     FROM peminjaman p
     JOIN alat a ON a.id_alat = p.id_alat
     LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
     WHERE p.id_user = $1 AND p.status = 'Disetujui'
     ORDER BY p.tgl_rencana_kembali ASC`,
    [user.id_user, today]
  );

  return (
    <AppShell user={user} title="Barang yang Sedang Dipinjam" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ marginBottom: "1.2rem" }}>
        <h2 style={{ fontSize: "1.35rem" }}>Pengembalian Alat yang Sedang Anda Gunakan</h2>
        <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
          Estimasi denda dihitung langsung oleh fungsi SQL <code>fn_hitung_denda</code>. Klik konfirmasi jika Anda siap menyerahkan fisik alat ke petugas sarpras.
        </p>
      </div>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Alat &amp; Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Estimasi Denda</th>
                <th style={{ textAlign: "right" }}>Konfirmasi Pengembalian</th>
              </tr>
            </thead>
            <tbody>
              {res.rows.length === 0 ? (
                <tr>
                  <td colSpan={5}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Tidak ada alat yang sedang dipinjam</div>
                      <p className="empty-state-desc">Seluruh peminjaman Anda sudah selesai dikembalikan.</p>
                      <Link href="/peminjam/alat" className="btn-primary-action">Buka Katalog Alat</Link>
                    </div>
                  </td>
                </tr>
              ) : (
                res.rows.map((p) => {
                  const idNum = Number(p.id_peminjaman);
                  const diff = diffDaysFromToday(toIsoDateString(p.tgl_rencana_kembali));
                  const isLate = diff < 0;
                  const estimasi = Number(p.estimasi_denda ?? 0);
                  return (
                    <tr key={p.id_peminjaman} style={isLate ? { backgroundColor: "#FFFBFB" } : undefined}>
                      <td>
                        <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                          <img src={resolveImageUrl(p.nama_alat, p.nama_kategori ?? "")} alt={p.nama_alat} width={48} height={48} className="item-thumb" />
                          <div>
                            <div className="table-primary-text">{p.nama_alat}</div>
                            <div className="table-secondary-text">{p.jumlah_pinjam} unit dipinjam</div>
                          </div>
                        </div>
                      </td>
                      <td className="tabular-nums">{formatDateId(p.tgl_pinjam)}</td>
                      <td className="tabular-nums">
                        <div style={{ fontWeight: 700, color: isLate ? "#991B1B" : undefined }}>
                          {formatDateId(p.tgl_rencana_kembali)}
                        </div>
                        <span className={`badge-pill-soft ${isLate ? "badge-status-ditolak" : diff === 0 ? "badge-status-pending" : "badge-status-disetujui"}`}>
                          {isLate ? `Terlambat ${Math.abs(diff)} Hari` : diff === 0 ? "Jatuh Tempo Hari Ini" : `Sisa ${diff} Hari`}
                        </span>
                      </td>
                      <td className="font-mono" style={{ color: estimasi > 0 ? "#991B1B" : "#065F46", fontWeight: 800 }}>
                        {formatRupiah(estimasi)}
                      </td>
                      <td style={{ textAlign: "right" }}>
                        <form action={konfirmasiPengembalianAction.bind(null, idNum)} style={{ display: "inline-flex", gap: "0.4rem", flexWrap: "wrap", justifyContent: "flex-end" }}>
                          <input
                            type="text"
                            name="catatan"
                            placeholder="Catatan (opsional)"
                            className="input-control"
                            style={{ minHeight: 38, width: 160, fontSize: "0.8rem", padding: "0.3rem 0.6rem" }}
                          />
                          <button type="submit" className="btn-approve-row">Konfirmasi Siap Kembali</button>
                        </form>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </section>
    </AppShell>
  );
}
