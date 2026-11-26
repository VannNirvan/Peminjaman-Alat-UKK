import Link from "next/link";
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
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PeminjamDashboardPage() {
  const user = await requireRole("peminjam");
  const flash = await getFlash();

  const [countsRes, dendaRes, aktifRes, riwayatRes] = await Promise.all([
    query<{ aktif: string; pending: string; selesai: string }>(
      `SELECT
         COUNT(*) FILTER (WHERE status = 'Disetujui')::text AS aktif,
         COUNT(*) FILTER (WHERE status = 'Pending')::text AS pending,
         COUNT(*) FILTER (WHERE status = 'Dikembalikan')::text AS selesai
       FROM peminjaman WHERE id_user = $1`,
      [user.id_user]
    ),
    query<{ total_denda: string }>(
      `SELECT COALESCE(SUM(pg.total_denda), 0)::text AS total_denda
       FROM peminjaman pm
       JOIN pengembalian pg ON pg.id_peminjaman = pm.id_peminjaman
       WHERE pm.id_user = $1`,
      [user.id_user]
    ),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_rencana_kembali: string;
      nama_alat: string | null;
      nama_kategori: string | null;
    }>(
      `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_rencana_kembali, a.nama_alat, k.nama_kategori
       FROM peminjaman p
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       WHERE p.id_user = $1 AND p.status = 'Disetujui'
       ORDER BY p.tgl_rencana_kembali ASC`,
      [user.id_user]
    ),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_pinjam: string;
      status: string;
      nama_alat: string | null;
      nama_kategori: string | null;
      total_denda: string | null;
    }>(
      `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.status,
              a.nama_alat, k.nama_kategori, pg.total_denda
       FROM peminjaman p
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
       WHERE p.id_user = $1
       ORDER BY p.id_peminjaman DESC
       LIMIT 5`,
      [user.id_user]
    ),
  ]);

  const aktifCount = Number(countsRes.rows[0]?.aktif ?? 0);
  const pendingCount = Number(countsRes.rows[0]?.pending ?? 0);
  const selesaiCount = Number(countsRes.rows[0]?.selesai ?? 0);
  const totalDendaSaya = Number(dendaRes.rows[0]?.total_denda ?? 0);

  return (
    <AppShell user={user} title="Dashboard Peminjam" todayLabel={formatTodayHeader()} flash={flash}>
      <section className="dash-header" aria-label="Ringkasan Akun Peminjam">
        <div>
          <h2 className="dash-greeting">Halo, {user.nama_lengkap}</h2>
          <p className="dash-subtitle">
            Pilih peralatan praktik atau pembelajaran dari katalog sekolah, pantau status verifikasi petugas, dan perhatikan batas tanggal pengembalian agar bebas dari denda keterlambatan.
          </p>
        </div>
        <div style={{ display: "flex", flexWrap: "wrap", gap: "0.6rem" }}>
          <Link href="/peminjam/alat" className="btn-outline-action">Lihat Katalog Alat</Link>
          <Link href="/peminjam/pinjam/tambah" className="btn-primary-action">+ Ajukan Peminjaman</Link>
        </div>
      </section>

      <div className="metric-ledger cols-4" style={{ marginBottom: "1.4rem" }}>
        <Link href="/peminjam/kembali" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Sedang Dipinjam</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#EFF6FF", color: "#1D4ED8" }}>A</span>
          </div>
          <div className="metric-value" style={{ color: "var(--primary)" }}>{aktifCount}</div>
          <div className="metric-note">Alat yang sedang Anda gunakan</div>
        </Link>

        <Link href="/peminjam/pinjam" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Menunggu Persetujuan</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#FFFBEB", color: "#92400E" }}>P</span>
          </div>
          <div className="metric-value" style={{ color: pendingCount > 0 ? "#92400E" : undefined }}>{pendingCount}</div>
          <div className="metric-note">Sedang ditinjau petugas sarpras</div>
        </Link>

        <Link href="/peminjam/pinjam" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Selesai Dikembalikan</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#ECFDF5", color: "#065F46" }}>✓</span>
          </div>
          <div className="metric-value" style={{ color: "#065F46" }}>{selesaiCount}</div>
          <div className="metric-note">Total riwayat pinjaman tuntas</div>
        </Link>

        <Link href="/peminjam/pinjam" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Catatan Denda Saya</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#FEF2F2", color: "#991B1B" }}>Rp</span>
          </div>
          <div className="metric-value is-currency" style={{ color: totalDendaSaya > 0 ? "#991B1B" : undefined }}>
            {formatRupiah(totalDendaSaya)}
          </div>
          <div className="metric-note">Akumulasi denda keterlambatan</div>
        </Link>
      </div>

      <div className="dash-grid-split">
        <section className="workspace-panel">
          <div className="workspace-panel-head">
            <div>
              <h3 className="workspace-panel-title">Alat yang Sedang Anda Pinjam</h3>
              <p className="workspace-panel-sub">Pastikan pengembalian dilakukan sebelum melewati batas tanggal</p>
            </div>
            <Link href="/peminjam/kembali" className="panel-link-btn">Halaman Pengembalian</Link>
          </div>
          <div className="table-wrap">
            <table className="table-clean">
              <thead>
                <tr>
                  <th>Alat Sekolah</th>
                  <th>Jumlah</th>
                  <th>Batas Pengembalian</th>
                  <th style={{ textAlign: "right" }}>Tindakan</th>
                </tr>
              </thead>
              <tbody>
                {aktifRes.rows.length === 0 ? (
                  <tr>
                    <td colSpan={4}>
                      <div className="empty-state-box">
                        <div className="empty-state-title">Tidak ada pinjaman aktif saat ini</div>
                        <p className="empty-state-desc">Anda tidak sedang meminjam alat sekolah. Silakan buka katalog untuk melihat ketersediaan unit.</p>
                        <Link href="/peminjam/alat" className="btn-primary-action">Jelajahi Katalog Alat</Link>
                      </div>
                    </td>
                  </tr>
                ) : (
                  aktifRes.rows.map((p) => {
                    const diff = diffDaysFromToday(p.tgl_rencana_kembali);
                    const isLate = diff < 0;
                    return (
                      <tr key={p.id_peminjaman}>
                        <td>
                          <div style={{ display: "flex", alignItems: "center", gap: "0.7rem" }}>
                            <img src={resolveImageUrl(p.nama_alat ?? "", p.nama_kategori ?? "")} alt={p.nama_alat ?? "Alat"} width={48} height={48} className="item-thumb" />
                            <div>
                              <div className="table-primary-text">{p.nama_alat ?? "-"}</div>
                              <div className="table-secondary-text">{p.nama_kategori ?? "Umum"}</div>
                            </div>
                          </div>
                        </td>
                        <td><span className="badge-pill-soft">{p.jumlah_pinjam} Unit</span></td>
                        <td className="tabular-nums">
                          <div style={{ fontWeight: 700, color: isLate ? "#991B1B" : undefined }}>{formatDateId(p.tgl_rencana_kembali)}</div>
                          <span className={`badge-pill-soft ${isLate ? "badge-status-ditolak" : diff === 0 ? "badge-status-pending" : "badge-status-disetujui"}`}>
                            {isLate ? `Terlambat ${Math.abs(diff)} Hari` : diff === 0 ? "Jatuh Tempo Hari Ini" : `Sisa ${diff} Hari`}
                          </span>
                        </td>
                        <td style={{ textAlign: "right" }}>
                          <Link href="/peminjam/kembali" className="btn-table-action">Kembalikan</Link>
                        </td>
                      </tr>
                    );
                  })
                )}
              </tbody>
            </table>
          </div>
        </section>

        <section className="workspace-panel">
          <div className="workspace-panel-head">
            <div>
              <h3 className="workspace-panel-title">Riwayat Pengajuan Terakhir</h3>
              <p className="workspace-panel-sub">5 permohonan peminjaman terbaru milik akun Anda</p>
            </div>
            <Link href="/peminjam/pinjam" className="panel-link-btn">Semua Riwayat</Link>
          </div>
          {riwayatRes.rows.length === 0 ? (
            <div className="empty-state-box">
              <div className="empty-state-title">Belum ada riwayat peminjaman</div>
              <Link href="/peminjam/pinjam/tambah" className="btn-outline-action">Ajukan Peminjaman Pertama</Link>
            </div>
          ) : (
            <ul className="activity-feed">
              {riwayatRes.rows.map((r) => {
                const badgeClass =
                  r.status === "Disetujui"
                    ? "badge-status-disetujui"
                    : r.status === "Pending"
                    ? "badge-status-pending"
                    : r.status === "Ditolak"
                    ? "badge-status-ditolak"
                    : "badge-status-dikembalikan";
                return (
                  <li key={r.id_peminjaman} className="activity-row" style={{ alignItems: "center" }}>
                    <img src={resolveImageUrl(r.nama_alat ?? "", r.nama_kategori ?? "")} alt={r.nama_alat ?? "Alat"} width={48} height={48} className="item-thumb" />
                    <div style={{ flex: 1, minWidth: 0 }}>
                      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "0.5rem" }}>
                        <span className="table-primary-text" style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>
                          {r.nama_alat ?? "-"}
                        </span>
                        <span className={`badge-pill-soft ${badgeClass}`}>
                          {r.status === "Pending" ? "Menunggu" : r.status}
                        </span>
                      </div>
                      <div style={{ display: "flex", justifyContent: "space-between", gap: "0.5rem", fontSize: "0.81rem", color: "var(--text-muted)", marginTop: "0.2rem" }}>
                        <span>{r.jumlah_pinjam} unit, pinjam {formatDateId(r.tgl_pinjam)}</span>
                        {Number(r.total_denda ?? 0) > 0 && (
                          <span className="font-mono" style={{ color: "#991B1B", fontWeight: 800 }}>
                            Denda: {formatRupiah(r.total_denda)}
                          </span>
                        )}
                      </div>
                    </div>
                  </li>
                );
              })}
            </ul>
          )}
        </section>
      </div>
    </AppShell>
  );
}
