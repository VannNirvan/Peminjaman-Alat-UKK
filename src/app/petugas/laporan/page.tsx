import Link from "next/link";
import { AppShell } from "@/components/AppShell";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatDateId, formatRupiah, formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PetugasLaporanPage({
  searchParams,
}: {
  searchParams: Promise<{ tgl_mulai?: string; tgl_selesai?: string; status?: string; page?: string }>;
}) {
  const user = await requireRole("petugas");
  const flash = await getFlash();
  const params = await searchParams;

  const tglMulai = (params.tgl_mulai ?? "").trim();
  const tglSelesai = (params.tgl_selesai ?? "").trim();
  const status = (params.status ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 15;

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (tglMulai) {
    vals.push(tglMulai);
    conds.push(`p.tgl_pinjam >= $${vals.length}::date`);
  }
  if (tglSelesai) {
    vals.push(tglSelesai);
    conds.push(`p.tgl_pinjam <= $${vals.length}::date`);
  }
  if (status) {
    vals.push(status);
    conds.push(`p.status = $${vals.length}`);
  }
  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";

  const [summaryRes, listRes] = await Promise.all([
    query<{ total_data: string; total_unit: string; total_denda: string }>(
      `SELECT
         COUNT(p.id_peminjaman)::text AS total_data,
         COALESCE(SUM(p.jumlah_pinjam) FILTER (WHERE p.status IN ('Disetujui', 'Dikembalikan')), 0)::text AS total_unit,
         COALESCE(SUM(pg.total_denda), 0)::text AS total_denda
       FROM peminjaman p
       LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
       ${whereSql}`,
      vals
    ),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_pinjam: string;
      tgl_rencana_kembali: string;
      status: string;
      nama_lengkap: string | null;
      nama_alat: string | null;
      tgl_kembali_aktual: string | null;
      total_denda: string | null;
    }>(
      `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali, p.status,
              u.nama_lengkap, a.nama_alat, pg.tgl_kembali_aktual, pg.total_denda
       FROM peminjaman p
       LEFT JOIN users u ON u.id_user = p.id_user
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
       ${whereSql}
       ORDER BY p.id_peminjaman DESC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const totalData = Number(summaryRes.rows[0]?.total_data ?? 0);
  const totalUnit = Number(summaryRes.rows[0]?.total_unit ?? 0);
  const totalDenda = Number(summaryRes.rows[0]?.total_denda ?? 0);

  const printQuery = new URLSearchParams();
  if (tglMulai) printQuery.set("tgl_mulai", tglMulai);
  if (tglSelesai) printQuery.set("tgl_selesai", tglSelesai);
  if (status) printQuery.set("status", status);
  const cetakHref = `/petugas/laporan/cetak${printQuery.toString() ? `?${printQuery.toString()}` : ""}`;

  return (
    <AppShell user={user} title="Laporan Sirkulasi" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "1rem", flexWrap: "wrap", marginBottom: "1.2rem" }}>
        <div>
          <h2 style={{ fontSize: "1.35rem" }}>Laporan Peminjaman &amp; Pengembalian Alat</h2>
          <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
            Saring transaksi berdasarkan rentang tanggal atau status, lalu cetak dokumen resmi ber-kop SMK Telekomunikasi DU.
          </p>
        </div>
        <Link href={cetakHref} target="_blank" className="btn-primary-action">
          Buka Pratinjau Cetak / PDF
        </Link>
      </div>

      <form method="GET" className="filter-toolbar">
        <input type="date" name="tgl_mulai" defaultValue={tglMulai} className="input-control" style={{ flex: "0 1 180px" }} aria-label="Tanggal mulai" />
        <input type="date" name="tgl_selesai" defaultValue={tglSelesai} className="input-control" style={{ flex: "0 1 180px" }} aria-label="Tanggal selesai" />
        <select name="status" defaultValue={status} className="select-control" style={{ flex: "0 1 190px" }}>
          <option value="">Semua Status</option>
          <option value="Pending">Pending</option>
          <option value="Disetujui">Disetujui</option>
          <option value="Dikembalikan">Dikembalikan</option>
          <option value="Ditolak">Ditolak</option>
        </select>
        <button type="submit" className="btn-primary-action">Terapkan Filter</button>
        {(tglMulai || tglSelesai || status) && <Link href="/petugas/laporan" className="btn-outline-action">Reset</Link>}
      </form>

      <div className="metric-ledger" style={{ marginBottom: "1.35rem" }}>
        <div className="metric-cell">
          <span className="metric-label">Total Transaksi</span>
          <div className="metric-value">{totalData}</div>
          <span className="metric-note">Sesuai filter laporan aktif</span>
        </div>
        <div className="metric-cell">
          <span className="metric-label">Total Unit Dipinjam</span>
          <div className="metric-value" style={{ color: "var(--primary)" }}>{totalUnit}</div>
          <span className="metric-note">Transaksi disetujui &amp; selesai</span>
        </div>
        <div className="metric-cell">
          <span className="metric-label">Total Denda Terkumpul</span>
          <div className="metric-value is-currency" style={{ color: totalDenda > 0 ? "#991B1B" : "#065F46" }}>
            {formatRupiah(totalDenda)}
          </div>
          <span className="metric-note">Akumulasi keterlambatan pengembalian</span>
        </div>
      </div>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>ID</th>
                <th>Peminjam</th>
                <th>Alat &amp; Qty</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Aktual Kembali</th>
                <th>Status</th>
                <th>Denda</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={7}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Tidak ada data laporan pada periode ini</div>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((r) => (
                  <tr key={r.id_peminjaman}>
                    <td className="font-mono">#{r.id_peminjaman}</td>
                    <td style={{ fontWeight: 700 }}>{r.nama_lengkap ?? "-"}</td>
                    <td>{r.nama_alat ?? "-"} ({r.jumlah_pinjam} unit)</td>
                    <td className="tabular-nums">{formatDateId(r.tgl_pinjam)}</td>
                    <td className="tabular-nums">{r.tgl_kembali_aktual ? formatDateId(r.tgl_kembali_aktual) : "-"}</td>
                    <td><span className="badge-pill-soft">{r.status}</span></td>
                    <td className="font-mono" style={{ color: Number(r.total_denda ?? 0) > 0 ? "#991B1B" : "#065F46" }}>
                      {formatRupiah(r.total_denda ?? 0)}
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
        <Pagination
          basePath="/petugas/laporan"
          currentPage={page}
          totalItems={totalData}
          perPage={perPage}
          queryParams={{ tgl_mulai: tglMulai, tgl_selesai: tglSelesai, status }}
        />
      </section>
    </AppShell>
  );
}
