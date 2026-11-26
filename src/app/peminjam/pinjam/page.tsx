import Link from "next/link";
import { AppShell } from "@/components/AppShell";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatDateId, formatRupiah, formatTodayHeader, resolveImageUrl } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PeminjamPinjamIndexPage({
  searchParams,
}: {
  searchParams: Promise<{ status?: string; page?: string }>;
}) {
  const user = await requireRole("peminjam");
  const flash = await getFlash();
  const params = await searchParams;

  const status = (params.status ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const vals: unknown[] = [user.id_user];
  const statusCond = status ? (vals.push(status), `AND p.status = $2`) : "";

  const [countRes, listRes] = await Promise.all([
    query<{ total: string }>(`SELECT COUNT(*)::text AS total FROM peminjaman p WHERE p.id_user = $1 ${statusCond}`, vals),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_pinjam: string;
      tgl_rencana_kembali: string;
      status: string;
      keperluan: string | null;
      nama_alat: string | null;
      nama_kategori: string | null;
      total_denda: string | null;
      tgl_kembali_aktual: string | null;
    }>(
      `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali, p.status, p.keperluan,
              a.nama_alat, k.nama_kategori, pg.total_denda, pg.tgl_kembali_aktual
       FROM peminjaman p
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
       WHERE p.id_user = $1 ${statusCond}
       ORDER BY p.id_peminjaman DESC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const total = Number(countRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Riwayat Peminjaman" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "1rem", flexWrap: "wrap", marginBottom: "1.2rem" }}>
        <div>
          <h2 style={{ fontSize: "1.35rem" }}>Riwayat Peminjaman Saya</h2>
          <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
            Pantau seluruh permohonan peminjaman, status persetujuan petugas, serta catatan denda Anda.
          </p>
        </div>
        <Link href="/peminjam/pinjam/tambah" className="btn-primary-action">+ Ajukan Peminjaman</Link>
      </div>

      <div className="filter-tabs-row">
        {["", "Pending", "Disetujui", "Dikembalikan", "Ditolak"].map((st) => (
          <Link
            key={st || "all"}
            href={st ? `/peminjam/pinjam?status=${st}` : "/peminjam/pinjam"}
            className={`filter-tab-link ${status === st ? "is-active" : ""}`}
          >
            {st || "Semua Status"}
          </Link>
        ))}
      </div>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Alat Sekolah</th>
                <th>Jumlah</th>
                <th>Jadwal Pinjam</th>
                <th>Status</th>
                <th>Denda</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={5}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Belum ada riwayat peminjaman</div>
                      <Link href="/peminjam/alat" className="btn-primary-action">Buka Katalog Alat</Link>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((r) => {
                  const badgeClass =
                    r.status === "Disetujui"
                      ? "badge-status-disetujui"
                      : r.status === "Pending"
                      ? "badge-status-pending"
                      : r.status === "Ditolak"
                      ? "badge-status-ditolak"
                      : "badge-status-dikembalikan";
                  return (
                    <tr key={r.id_peminjaman}>
                      <td>
                        <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                          <img src={resolveImageUrl(r.nama_alat ?? "", r.nama_kategori ?? "")} alt={r.nama_alat ?? "Alat"} width={48} height={48} className="item-thumb" />
                          <div>
                            <div className="table-primary-text">{r.nama_alat ?? "-"}</div>
                            <div className="table-secondary-text">{r.keperluan ?? "-"}</div>
                          </div>
                        </div>
                      </td>
                      <td>{r.jumlah_pinjam} unit</td>
                      <td className="tabular-nums">
                        <div style={{ fontWeight: 700 }}>{formatDateId(r.tgl_pinjam)}</div>
                        <div className="table-secondary-text">Batas: {formatDateId(r.tgl_rencana_kembali)}</div>
                      </td>
                      <td>
                        <span className={`badge-pill-soft ${badgeClass}`}>
                          {r.status === "Pending" ? "Menunggu" : r.status}
                        </span>
                      </td>
                      <td className="font-mono" style={{ color: Number(r.total_denda ?? 0) > 0 ? "#991B1B" : "#065F46" }}>
                        {formatRupiah(r.total_denda ?? 0)}
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
        <Pagination basePath="/peminjam/pinjam" currentPage={page} totalItems={total} perPage={perPage} queryParams={{ status }} />
      </section>
    </AppShell>
  );
}
