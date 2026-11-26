import Link from "next/link";
import { AppShell } from "@/components/AppShell";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import {
  diffDaysFromToday,
  formatDateId,
  formatRupiah,
  formatTodayHeader,
  resolveImageUrl,
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PetugasPengembalianPage({
  searchParams,
}: {
  searchParams: Promise<{ filter?: string; q?: string; page?: string }>;
}) {
  const user = await requireRole("petugas");
  const flash = await getFlash();
  const params = await searchParams;

  const activeFilter = (params.filter ?? "").trim();
  const q = (params.q ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const conds = ["p.status = 'Disetujui'", "pg.id_pengembalian IS NULL"];
  const vals: unknown[] = [];

  if (activeFilter === "terlambat") {
    conds.push("p.tgl_rencana_kembali < CURRENT_DATE");
  }
  if (q) {
    vals.push(`%${q}%`);
    conds.push(
      `(u.nama_lengkap ILIKE $${vals.length} OR u.username ILIKE $${vals.length} OR a.nama_alat ILIKE $${vals.length} OR a.kode_alat ILIKE $${vals.length})`
    );
  }
  const whereSql = `WHERE ${conds.join(" AND ")}`;

  const [countsRes, totalRes, aktifRes, riwayatRes] = await Promise.all([
    query<{ semua: string; terlambat: string }>(`
      SELECT
        COUNT(*)::text AS semua,
        COUNT(*) FILTER (WHERE p.tgl_rencana_kembali < CURRENT_DATE)::text AS terlambat
      FROM peminjaman p
      LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
      WHERE p.status = 'Disetujui' AND pg.id_pengembalian IS NULL
    `),
    query<{ total: string }>(
      `SELECT COUNT(*)::text AS total
       FROM peminjaman p
       LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
       LEFT JOIN users u ON u.id_user = p.id_user
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       ${whereSql}`,
      vals
    ),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_pinjam: string;
      tgl_rencana_kembali: string;
      nama_lengkap: string | null;
      username: string | null;
      nama_alat: string | null;
      nama_kategori: string | null;
    }>(
      `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali,
              u.nama_lengkap, u.username, a.nama_alat, k.nama_kategori
       FROM peminjaman p
       LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
       LEFT JOIN users u ON u.id_user = p.id_user
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       ${whereSql}
       ORDER BY p.tgl_rencana_kembali ASC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
    query<{
      id_pengembalian: string;
      tgl_kembali_aktual: string;
      terlambat_hari: number;
      total_denda: string;
      kondisi_kembali: string;
      nama_lengkap: string | null;
      nama_alat: string | null;
    }>(`
      SELECT pg.id_pengembalian, pg.tgl_kembali_aktual, pg.terlambat_hari, pg.total_denda, pg.kondisi_kembali,
             u.nama_lengkap, a.nama_alat
      FROM pengembalian pg
      LEFT JOIN peminjaman pm ON pm.id_peminjaman = pg.id_peminjaman
      LEFT JOIN users u ON u.id_user = pm.id_user
      LEFT JOIN alat a ON a.id_alat = pm.id_alat
      ORDER BY pg.id_pengembalian DESC
      LIMIT 5
    `),
  ]);

  const total = Number(totalRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Pengembalian Barang" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ marginBottom: "1.1rem" }}>
        <h2 style={{ fontSize: "1.35rem" }}>Pemantauan &amp; Serah Terima Pengembalian Fisik</h2>
        <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
          Proses penerimaan kembali alat yang sedang dipinjam untuk menghitung denda otomatis dan memulihkan stok unit.
        </p>
      </div>

      <div className="filter-tabs-row">
        <Link href="/petugas/pengembalian" className={`filter-tab-link ${activeFilter === "" ? "is-active" : ""}`}>
          Semua Dipinjam ({countsRes.rows[0]?.semua ?? 0})
        </Link>
        <Link
          href="/petugas/pengembalian?filter=terlambat"
          className={`filter-tab-link is-danger ${activeFilter === "terlambat" ? "is-active" : ""}`}
        >
          Melewati Batas Waktu ({countsRes.rows[0]?.terlambat ?? 0})
        </Link>
      </div>

      <form method="GET" className="filter-toolbar">
        {activeFilter && <input type="hidden" name="filter" value={activeFilter} />}
        <input type="search" name="q" defaultValue={q} placeholder="Cari peminjam atau alat..." className="input-control" style={{ flex: "1 1 260px" }} />
        <button type="submit" className="btn-primary-action">Cari</button>
        {(q || activeFilter) && <Link href="/petugas/pengembalian" className="btn-outline-action">Reset</Link>}
      </form>

      <section className="workspace-panel" style={{ marginBottom: "1.5rem" }}>
        <div className="workspace-panel-head">
          <div>
            <h3 className="workspace-panel-title">Daftar Alat Belum Dikembalikan</h3>
            <p className="workspace-panel-sub">Klik Terima &amp; Proses untuk memeriksa fisik barang</p>
          </div>
        </div>
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Alat &amp; Jumlah</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th style={{ textAlign: "right" }}>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {aktifRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={5}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Tidak ada pinjaman aktif pada filter ini</div>
                    </div>
                  </td>
                </tr>
              ) : (
                aktifRes.rows.map((p) => {
                  const idNum = Number(p.id_peminjaman);
                  const diff = diffDaysFromToday(p.tgl_rencana_kembali);
                  const isLate = diff < 0;
                  return (
                    <tr key={p.id_peminjaman} style={isLate ? { backgroundColor: "#FFFBFB" } : undefined}>
                      <td>
                        <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                          <img src={resolveImageUrl(p.nama_alat ?? "", p.nama_kategori ?? "")} alt={p.nama_alat ?? "Alat"} width={48} height={48} className="item-thumb" />
                          <div>
                            <div className="table-primary-text">{p.nama_alat ?? "-"}</div>
                            <div className="table-secondary-text">{p.jumlah_pinjam} unit dipinjam</div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div style={{ fontWeight: 700 }}>{p.nama_lengkap ?? "-"}</div>
                        <div className="table-secondary-text">@{p.username ?? "-"}</div>
                      </td>
                      <td className="tabular-nums">{formatDateId(p.tgl_pinjam)}</td>
                      <td className="tabular-nums">
                        <div style={{ fontWeight: 700, color: isLate ? "#991B1B" : undefined }}>{formatDateId(p.tgl_rencana_kembali)}</div>
                        <span className={`badge-pill-soft ${isLate ? "badge-status-ditolak" : diff === 0 ? "badge-status-pending" : "badge-status-disetujui"}`}>
                          {isLate ? `Terlambat ${Math.abs(diff)} Hari` : diff === 0 ? "Batas Hari Ini" : `Sisa ${diff} Hari`}
                        </span>
                      </td>
                      <td style={{ textAlign: "right" }}>
                        <Link href={`/petugas/pengembalian/${idNum}/proses`} className="btn-approve-row">
                          Terima &amp; Proses
                        </Link>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
        <Pagination basePath="/petugas/pengembalian" currentPage={page} totalItems={total} perPage={perPage} queryParams={{ filter: activeFilter, q }} />
      </section>

      <section className="workspace-panel">
        <div className="workspace-panel-head">
          <h3 className="workspace-panel-title">5 Pengembalian Terakhir Selesai</h3>
        </div>
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Alat</th>
                <th>Peminjam</th>
                <th>Tgl Kembali</th>
                <th>Kondisi</th>
                <th>Denda</th>
              </tr>
            </thead>
            <tbody>
              {riwayatRes.rows.map((r) => (
                <tr key={r.id_pengembalian}>
                  <td style={{ fontWeight: 700 }}>{r.nama_alat ?? "-"}</td>
                  <td>{r.nama_lengkap ?? "-"}</td>
                  <td className="tabular-nums">{formatDateId(r.tgl_kembali_aktual)}</td>
                  <td><span className="badge-pill-soft badge-status-disetujui">{r.kondisi_kembali}</span></td>
                  <td className="font-mono" style={{ color: Number(r.total_denda) > 0 ? "#991B1B" : "#065F46", fontWeight: 800 }}>
                    {formatRupiah(r.total_denda)}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </AppShell>
  );
}
