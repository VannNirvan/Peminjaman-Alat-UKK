import Link from "next/link";
import { setujuiPeminjamanAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import {
  diffDaysFromToday,
  formatDateId,
  formatTodayHeader,
  getInitials,
  resolveImageUrl,
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PetugasDashboardPage() {
  const user = await requireRole("petugas");
  const flash = await getFlash();

  const [countsRes, kembaliTodayRes, pendingRes, aktifRes] = await Promise.all([
    query<{ pending: string; aktif: string; terlambat: string }>(`
      SELECT
        COUNT(*) FILTER (WHERE status = 'Pending')::text AS pending,
        COUNT(*) FILTER (WHERE status = 'Disetujui')::text AS aktif,
        COUNT(*) FILTER (WHERE status = 'Disetujui' AND tgl_rencana_kembali < CURRENT_DATE)::text AS terlambat
      FROM peminjaman
    `),
    query<{ cnt: string }>(
      "SELECT COUNT(*)::text AS cnt FROM pengembalian WHERE tgl_kembali_aktual = CURRENT_DATE"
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
    }>(`
      SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali,
             u.nama_lengkap, u.username, a.nama_alat, k.nama_kategori
      FROM peminjaman p
      LEFT JOIN users u ON u.id_user = p.id_user
      LEFT JOIN alat a ON a.id_alat = p.id_alat
      LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
      WHERE p.status = 'Pending'
      ORDER BY p.id_peminjaman ASC
      LIMIT 6
    `),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_rencana_kembali: string;
      nama_lengkap: string | null;
      username: string | null;
      nama_alat: string | null;
      nama_kategori: string | null;
    }>(`
      SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_rencana_kembali,
             u.nama_lengkap, u.username, a.nama_alat, k.nama_kategori
      FROM peminjaman p
      LEFT JOIN users u ON u.id_user = p.id_user
      LEFT JOIN alat a ON a.id_alat = p.id_alat
      LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
      WHERE p.status = 'Disetujui'
      ORDER BY p.tgl_rencana_kembali ASC
      LIMIT 6
    `),
  ]);

  const pendingCount = Number(countsRes.rows[0]?.pending ?? 0);
  const sedangDipinjamCount = Number(countsRes.rows[0]?.aktif ?? 0);
  const terlambatCount = Number(countsRes.rows[0]?.terlambat ?? 0);
  const kembaliHariIniCount = Number(kembaliTodayRes.rows[0]?.cnt ?? 0);

  return (
    <AppShell user={user} title="Dashboard Petugas Sarpras" todayLabel={formatTodayHeader()} flash={flash}>
      <section className="dash-header" aria-label="Meja Kerja Petugas Sarpras">
        <div>
          <h2 className="dash-greeting">Selamat bertugas, {user.nama_lengkap}</h2>
          <p className="dash-subtitle">
            {pendingCount > 0 ? (
              <>
                Saat ini terdapat <strong>{pendingCount} permohonan baru</strong> yang menunggu keputusan persetujuan dan{" "}
                <strong>{sedangDipinjamCount} peminjaman aktif</strong> yang sedang berjalan.
              </>
            ) : (
              "Seluruh pengajuan peminjaman telah diverifikasi. Anda dapat memantau pengembalian alat aktif atau mencetak laporan berkala."
            )}
          </p>
        </div>
        <div style={{ display: "flex", flexWrap: "wrap", gap: "0.6rem" }}>
          <Link href="/petugas/persetujuan" className="btn-primary-action">
            Periksa Pengajuan ({pendingCount})
          </Link>
          <Link href="/petugas/laporan" className="btn-outline-action">
            Cetak Laporan
          </Link>
        </div>
      </section>

      {terlambatCount > 0 && (
        <div className="dash-alert-strip is-danger" role="region" aria-label="Peringatan Peminjaman Jatuh Tempo">
          <div>
            <div style={{ fontWeight: 800, fontSize: "0.94rem" }}>
              {terlambatCount} peminjaman aktif telah melewati tanggal jatuh tempo
            </div>
            <div style={{ fontSize: "0.85rem", fontWeight: 600 }}>
              Denda keterlambatan akan dihitung otomatis oleh sistem saat fisik barang diterima kembali.
            </div>
          </div>
          <Link
            href="/petugas/pengembalian?filter=terlambat"
            className="btn-table-action"
            style={{ borderColor: "#FCA5A5", color: "#991B1B" }}
          >
            Periksa Barang Terlambat
          </Link>
        </div>
      )}

      <div className="metric-ledger cols-4" style={{ marginBottom: "1.4rem" }}>
        <Link href="/petugas/persetujuan" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Menunggu Persetujuan</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#FFFBEB", color: "#92400E" }}>!</span>
          </div>
          <div className="metric-value" style={{ color: pendingCount > 0 ? "#92400E" : undefined }}>{pendingCount}</div>
          <div className="metric-note">Permohonan baru perlu diverifikasi</div>
        </Link>

        <Link href="/petugas/pengembalian" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Sedang Dipinjam</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#EFF6FF", color: "#1D4ED8" }}>A</span>
          </div>
          <div className="metric-value" style={{ color: "var(--primary)" }}>{sedangDipinjamCount}</div>
          <div className="metric-note">Transaksi aktif di tangan peminjam</div>
        </Link>

        <Link href="/petugas/pengembalian?filter=terlambat" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Melewati Batas Waktu</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#FEF2F2", color: "#991B1B" }}>T</span>
          </div>
          <div className="metric-value" style={{ color: terlambatCount > 0 ? "#991B1B" : undefined }}>{terlambatCount}</div>
          <div className="metric-note">Wajib segera dikembalikan ke sarpras</div>
        </Link>

        <Link href="/petugas/laporan" className="metric-cell">
          <div className="metric-cell-head">
            <span className="metric-label">Selesai Hari Ini</span>
            <span className="metric-icon-chip" style={{ backgroundColor: "#ECFDF5", color: "#065F46" }}>✓</span>
          </div>
          <div className="metric-value" style={{ color: "#065F46" }}>{kembaliHariIniCount}</div>
          <div className="metric-note">Pengembalian fisik diterima hari ini</div>
        </Link>
      </div>

      <div className="dash-grid-equal">
        <section className="workspace-panel">
          <div className="workspace-panel-head">
            <div>
              <h3 className="workspace-panel-title">Permohonan Menunggu Persetujuan</h3>
              <p className="workspace-panel-sub">Setujui langsung atau buka halaman verifikasi untuk menolak</p>
            </div>
            <Link href="/petugas/persetujuan" className="panel-link-btn">Kelola Semua</Link>
          </div>
          <div className="table-wrap">
            <table className="table-clean">
              <thead>
                <tr>
                  <th>Alat &amp; Jumlah</th>
                  <th>Peminjam</th>
                  <th>Rencana Pinjam</th>
                  <th style={{ textAlign: "right" }}>Keputusan</th>
                </tr>
              </thead>
              <tbody>
                {pendingRes.rows.length === 0 ? (
                  <tr>
                    <td colSpan={4}>
                      <div className="empty-state-box">
                        <div className="empty-state-title">Antrean persetujuan bersih</div>
                        <p className="empty-state-desc">Seluruh pengajuan peminjaman yang masuk telah selesai diverifikasi.</p>
                      </div>
                    </td>
                  </tr>
                ) : (
                  pendingRes.rows.map((p) => {
                    const idNum = Number(p.id_peminjaman);
                    return (
                      <tr key={p.id_peminjaman}>
                        <td>
                          <div style={{ display: "flex", alignItems: "center", gap: "0.7rem" }}>
                            <img src={resolveImageUrl(p.nama_alat ?? "", p.nama_kategori ?? "")} alt={p.nama_alat ?? "Alat"} width={46} height={46} className="item-thumb" />
                            <div>
                              <div className="table-primary-text">{p.nama_alat ?? "-"}</div>
                              <div className="table-secondary-text" style={{ color: "var(--primary)" }}>{p.jumlah_pinjam} unit diminta</div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div style={{ display: "flex", alignItems: "center", gap: "0.55rem" }}>
                            <div className="user-avatar-sm">{getInitials(p.nama_lengkap ?? "U")}</div>
                            <div>
                              <div style={{ fontWeight: 700, fontSize: "0.88rem" }}>{p.nama_lengkap ?? "-"}</div>
                              <div className="table-secondary-text">@{p.username ?? "-"}</div>
                            </div>
                          </div>
                        </td>
                        <td className="tabular-nums">
                          <div style={{ fontWeight: 700, fontSize: "0.86rem" }}>{formatDateId(p.tgl_pinjam)}</div>
                          <div className="table-secondary-text">s.d. {formatDateId(p.tgl_rencana_kembali)}</div>
                        </td>
                        <td style={{ textAlign: "right" }}>
                          <form action={setujuiPeminjamanAction.bind(null, idNum, "/petugas/dashboard")}>
                            <button type="submit" className="btn-approve-row">Setujui</button>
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

        <section className="workspace-panel">
          <div className="workspace-panel-head">
            <div>
              <h3 className="workspace-panel-title">Alat Sedang Dipinjam</h3>
              <p className="workspace-panel-sub">Diurutkan dari batas waktu pengembalian paling dekat</p>
            </div>
            <Link href="/petugas/pengembalian" className="panel-link-btn">Pantau Semua</Link>
          </div>
          <div className="table-wrap">
            <table className="table-clean">
              <thead>
                <tr>
                  <th>Alat &amp; Jumlah</th>
                  <th>Peminjam</th>
                  <th>Batas Kembali</th>
                  <th style={{ textAlign: "right" }}>Serah Terima</th>
                </tr>
              </thead>
              <tbody>
                {aktifRes.rows.length === 0 ? (
                  <tr>
                    <td colSpan={4}>
                      <div className="empty-state-box">
                        <div className="empty-state-title">Tidak ada pinjaman yang sedang berjalan</div>
                      </div>
                    </td>
                  </tr>
                ) : (
                  aktifRes.rows.map((p) => {
                    const idNum = Number(p.id_peminjaman);
                    const diff = diffDaysFromToday(p.tgl_rencana_kembali);
                    const isLate = diff < 0;
                    return (
                      <tr key={p.id_peminjaman}>
                        <td>
                          <div style={{ display: "flex", alignItems: "center", gap: "0.7rem" }}>
                            <img src={resolveImageUrl(p.nama_alat ?? "", p.nama_kategori ?? "")} alt={p.nama_alat ?? "Alat"} width={46} height={46} className="item-thumb" />
                            <div>
                              <div className="table-primary-text">{p.nama_alat ?? "-"}</div>
                              <div className="table-secondary-text">{p.jumlah_pinjam} unit dipinjam</div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div style={{ fontWeight: 700, fontSize: "0.88rem" }}>{p.nama_lengkap ?? "-"}</div>
                          <div className="table-secondary-text">@{p.username ?? "-"}</div>
                        </td>
                        <td className="tabular-nums">
                          <div style={{ fontWeight: 700, color: isLate ? "#991B1B" : undefined }}>{formatDateId(p.tgl_rencana_kembali)}</div>
                          <div style={{ marginTop: "0.2rem" }}>
                            {isLate ? (
                              <span className="badge-pill-soft badge-status-ditolak">Terlambat {Math.abs(diff)} Hari</span>
                            ) : diff === 0 ? (
                              <span className="badge-pill-soft badge-status-pending">Batas Hari Ini</span>
                            ) : (
                              <span className="badge-pill-soft badge-status-disetujui">Sisa {diff} Hari</span>
                            )}
                          </div>
                        </td>
                        <td style={{ textAlign: "right" }}>
                          <Link href={`/petugas/pengembalian/${idNum}/proses`} className="btn-table-action">
                            Terima Kembali
                          </Link>
                        </td>
                      </tr>
                    );
                  })
                )}
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </AppShell>
  );
}
