import Link from "next/link";
import { AppShell } from "@/components/AppShell";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import {
  diffDaysFromToday,
  formatDateId,
  formatRelativeTimeId,
  formatRupiah,
  formatTodayHeader,
  getInitials,
  resolveImageUrl,
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminDashboardPage() {
  const user = await requireRole("admin");
  const flash = await getFlash();

  const [userRes, alatRes, pinjamRes, dendaRes, recentPinjamRes, recentLogsRes] = await Promise.all([
    query<{ total_user: string }>("SELECT COUNT(*)::text AS total_user FROM users"),
    query<{
      total_alat: string;
      stok_total: string;
      stok_tersedia: string;
      perlu_perhatian: string;
    }>(`
      SELECT
        COUNT(*)::text AS total_alat,
        COALESCE(SUM(stok_total), 0)::text AS stok_total,
        COALESCE(SUM(stok_tersedia), 0)::text AS stok_tersedia,
        COUNT(*) FILTER (WHERE kondisi <> 'Baik')::text AS perlu_perhatian
      FROM alat
    `),
    query<{ aktif: string; pending: string; terlambat: string }>(`
      SELECT
        COUNT(*) FILTER (WHERE status = 'Disetujui')::text AS aktif,
        COUNT(*) FILTER (WHERE status = 'Pending')::text AS pending,
        COUNT(*) FILTER (WHERE status = 'Disetujui' AND tgl_rencana_kembali < CURRENT_DATE)::text AS terlambat
      FROM peminjaman
    `),
    query<{ total_denda: string }>("SELECT COALESCE(SUM(total_denda), 0)::text AS total_denda FROM pengembalian"),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_pinjam: string;
      tgl_rencana_kembali: string;
      status: string;
      nama_lengkap: string | null;
      username: string | null;
      nama_alat: string | null;
      nama_kategori: string | null;
    }>(`
      SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali, p.status,
             u.nama_lengkap, u.username, a.nama_alat, k.nama_kategori
      FROM peminjaman p
      LEFT JOIN users u ON u.id_user = p.id_user
      LEFT JOIN alat a ON a.id_alat = p.id_alat
      LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
      ORDER BY p.id_peminjaman DESC
      LIMIT 6
    `),
    query<{
      id_log: string;
      aksi: string;
      deskripsi: string;
      waktu: string;
      nama_lengkap: string | null;
    }>(`
      SELECT l.id_log, l.aksi, l.deskripsi, l.waktu, u.nama_lengkap
      FROM log_aktivitas l
      LEFT JOIN users u ON u.id_user = l.id_user
      ORDER BY l.id_log DESC
      LIMIT 7
    `),
  ]);

  const totalUser = Number(userRes.rows[0]?.total_user ?? 0);
  const totalAlat = Number(alatRes.rows[0]?.total_alat ?? 0);
  const stokTotal = Number(alatRes.rows[0]?.stok_total ?? 0);
  const stokTersedia = Number(alatRes.rows[0]?.stok_tersedia ?? 0);
  const perluPerhatian = Number(alatRes.rows[0]?.perlu_perhatian ?? 0);
  const peminjamanAktif = Number(pinjamRes.rows[0]?.aktif ?? 0);
  const peminjamanPending = Number(pinjamRes.rows[0]?.pending ?? 0);
  const peminjamanTerlambat = Number(pinjamRes.rows[0]?.terlambat ?? 0);
  const totalDenda = Number(dendaRes.rows[0]?.total_denda ?? 0);
  const rasioStok = stokTotal > 0 ? Math.round((stokTersedia / stokTotal) * 100) : 0;
  const unitDipinjam = Math.max(0, stokTotal - stokTersedia);

  return (
    <AppShell user={user} title="Dashboard Utama" todayLabel={formatTodayHeader()} flash={flash}>
      <section className="dash-header" aria-label="Ringkasan Eksekutif">
        <div>
          <h2 className="dash-greeting">Halo, {user.nama_lengkap}</h2>
          <p className="dash-subtitle">
            Pantau ketersediaan unit inventaris sekolah, sirkulasi peminjaman aktif, dan rekaman audit sistem dalam satu tampilan yang ringkas.
          </p>
        </div>
        <div style={{ display: "flex", flexWrap: "wrap", gap: "0.6rem" }}>
          <Link href="/admin/alat/create" className="btn-primary-action">
            + Tambah Alat Baru
          </Link>
          <Link href="/admin/users/create" className="btn-outline-action">
            + Tambah Pengguna
          </Link>
        </div>
      </section>

      {peminjamanTerlambat > 0 ? (
        <div className="dash-alert-strip is-danger" role="region" aria-label="Peringatan Keterlambatan">
          <div>
            <div style={{ fontWeight: 800, fontSize: "0.94rem" }}>
              Terdapat {peminjamanTerlambat} transaksi peminjaman yang melewati batas pengembalian
            </div>
            <div style={{ fontSize: "0.85rem", fontWeight: 600 }}>
              Segera koordinasikan tindak lanjut pengembalian bersama petugas sarpras.
            </div>
          </div>
          <Link
            href="/admin/peminjaman?status=Terlambat"
            className="btn-table-action"
            style={{ borderColor: "#FCA5A5", color: "#991B1B" }}
          >
            Periksa Barang Terlambat
          </Link>
        </div>
      ) : peminjamanPending > 0 ? (
        <div className="dash-alert-strip" role="region" aria-label="Informasi Antrean Persetujuan">
          <div>
            <div style={{ fontWeight: 800, fontSize: "0.94rem" }}>
              {peminjamanPending} permohonan peminjaman menunggu verifikasi
            </div>
            <div style={{ fontSize: "0.85rem", fontWeight: 600 }}>
              Pengajuan baru dari siswa atau guru siap ditinjau pada daftar transaksi.
            </div>
          </div>
          <Link
            href="/admin/peminjaman?status=Pending"
            className="btn-table-action"
            style={{ borderColor: "#FCD34D", color: "#92400E" }}
          >
            Tinjau Permohonan
          </Link>
        </div>
      ) : null}

      <div className="dash-grid-2">
        <div className="inventory-spotlight">
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: "0.75rem" }}>
            <div>
              <h3 style={{ fontSize: "0.92rem", color: "var(--text-secondary)" }}>Ketersediaan Unit Inventaris</h3>
              <div className="spotlight-figure" style={{ marginTop: "0.5rem" }}>
                {stokTersedia} <span>dari {stokTotal} unit siap pakai</span>
              </div>
            </div>
            <Link href="/admin/alat" className="panel-link-btn">
              Kelola Alat
            </Link>
          </div>

          <div>
            <div style={{ display: "flex", justifyContent: "space-between", fontSize: "0.84rem", fontWeight: 700, marginBottom: "0.45rem" }}>
              <span style={{ color: "var(--primary)" }}>{rasioStok}% unit tersedia di ruang sarpras</span>
              <span style={{ color: "var(--text-muted)" }}>{unitDipinjam} unit sedang dipinjam</span>
            </div>
            <div className="stock-meter-track" role="progressbar" aria-valuenow={rasioStok} aria-valuemin={0} aria-valuemax={100}>
              <div className="stock-meter-fill" style={{ width: `${rasioStok}%` }} />
            </div>
          </div>

          <div style={{ display: "flex", flexWrap: "wrap", justifyContent: "space-between", gap: "0.5rem", paddingTop: "0.75rem", borderTop: "1px solid var(--border)" }}>
            <span className="badge-pill-soft">{totalAlat} Jenis Barang di Katalog</span>
            {perluPerhatian > 0 ? (
              <span className="badge-pill-soft badge-status-pending">{perluPerhatian} Jenis Perlu Perawatan</span>
            ) : (
              <span className="badge-pill-soft badge-status-disetujui">Seluruh Barang Kondisi Baik</span>
            )}
          </div>
        </div>

        <div className="metric-ledger fill-row">
          <Link href="/admin/peminjaman?status=Disetujui" className="metric-cell">
            <div className="metric-cell-head">
              <span className="metric-label">Peminjaman Aktif</span>
              <span className="metric-icon-chip" style={{ backgroundColor: "#EFF6FF", color: "#1D4ED8" }}>P</span>
            </div>
            <div className="metric-value" style={{ color: "var(--primary)" }}>{peminjamanAktif}</div>
            <div className="metric-note">
              {peminjamanPending > 0 ? `${peminjamanPending} permohonan menunggu persetujuan` : "Tidak ada antrean pengajuan baru"}
            </div>
          </Link>

          <Link href="/admin/users" className="metric-cell">
            <div className="metric-cell-head">
              <span className="metric-label">Pengguna Terdaftar</span>
              <span className="metric-icon-chip" style={{ backgroundColor: "#ECFDF5", color: "#065F46" }}>U</span>
            </div>
            <div className="metric-value">{totalUser}</div>
            <div className="metric-note">Akun Admin, Petugas, Siswa, dan Guru</div>
          </Link>

          <Link href="/admin/pengembalian" className="metric-cell">
            <div className="metric-cell-head">
              <span className="metric-label">Kas Denda Tercatat</span>
              <span className="metric-icon-chip" style={{ backgroundColor: "#FEF2F2", color: "#991B1B" }}>Rp</span>
            </div>
            <div className="metric-value is-currency" style={{ color: totalDenda > 0 ? "#991B1B" : undefined }}>
              {formatRupiah(totalDenda)}
            </div>
            <div className="metric-note">Akumulasi denda pengembalian terlambat</div>
          </Link>
        </div>
      </div>

      <div className="dash-grid-split">
        <section className="workspace-panel" aria-labelledby="headingTransaksiTerbaru">
          <div className="workspace-panel-head">
            <div>
              <h3 className="workspace-panel-title" id="headingTransaksiTerbaru">Transaksi Peminjaman Terbaru</h3>
              <p className="workspace-panel-sub">Daftar pengajuan dan sirkulasi alat paling baru di sekolah</p>
            </div>
            <Link href="/admin/peminjaman" className="panel-link-btn">
              Semua Transaksi
            </Link>
          </div>
          <div className="table-wrap">
            <table className="table-clean">
              <thead>
                <tr>
                  <th>Alat yang Dipinjam</th>
                  <th>Peminjam</th>
                  <th>Jadwal Pinjam</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                {recentPinjamRes.rows.length === 0 ? (
                  <tr>
                    <td colSpan={4}>
                      <div className="empty-state-box">
                        <div className="empty-state-title">Belum ada transaksi peminjaman</div>
                        <p className="empty-state-desc">Transaksi peminjaman dari siswa atau guru akan tercatat di tabel ini.</p>
                      </div>
                    </td>
                  </tr>
                ) : (
                  recentPinjamRes.rows.map((p) => {
                    const diff = diffDaysFromToday(p.tgl_rencana_kembali);
                    const isOverdue = p.status === "Disetujui" && diff < 0;
                    const badgeClass =
                      p.status === "Disetujui"
                        ? isOverdue
                          ? "badge-status-ditolak"
                          : "badge-status-disetujui"
                        : p.status === "Pending"
                        ? "badge-status-pending"
                        : p.status === "Ditolak"
                        ? "badge-status-ditolak"
                        : "badge-status-dikembalikan";
                    const statusText =
                      p.status === "Pending"
                        ? "Menunggu"
                        : p.status === "Disetujui"
                        ? isOverdue
                          ? `Terlambat ${Math.abs(diff)} Hari`
                          : "Dipinjam"
                        : p.status;

                    return (
                      <tr key={p.id_peminjaman} style={isOverdue ? { backgroundColor: "#FFFBFB" } : undefined}>
                        <td>
                          <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                            <img
                              src={resolveImageUrl(p.nama_alat ?? "", p.nama_kategori ?? "")}
                              alt={p.nama_alat ?? "Alat Sekolah"}
                              width={50}
                              height={50}
                              className="item-thumb"
                            />
                            <div>
                              <div className="table-primary-text">{p.nama_alat ?? "Data Alat Dihapus"}</div>
                              <div className="table-secondary-text">
                                {p.jumlah_pinjam} unit ({p.nama_kategori ?? "Umum"})
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div style={{ display: "flex", alignItems: "center", gap: "0.6rem" }}>
                            <div className="user-avatar-sm" aria-hidden="true">
                              {getInitials(p.nama_lengkap ?? "U")}
                            </div>
                            <div>
                              <div style={{ fontWeight: 700, fontSize: "0.89rem" }}>{p.nama_lengkap ?? "Pengguna Dihapus"}</div>
                              <div className="table-secondary-text">Akun: {p.username ?? "-"}</div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div className="tabular-nums" style={{ fontWeight: 700, fontSize: "0.87rem" }}>
                            {formatDateId(p.tgl_pinjam)}
                          </div>
                          <div className="table-secondary-text tabular-nums">
                            Batas: {formatDateId(p.tgl_rencana_kembali)}
                          </div>
                        </td>
                        <td>
                          <span className={`badge-pill-soft ${badgeClass}`}>{statusText}</span>
                        </td>
                      </tr>
                    );
                  })
                )}
              </tbody>
            </table>
          </div>
        </section>

        <section className="workspace-panel" aria-labelledby="headingAuditLog">
          <div className="workspace-panel-head">
            <div>
              <h3 className="workspace-panel-title" id="headingAuditLog">Jejak Audit &amp; Aktivitas</h3>
              <p className="workspace-panel-sub">Catatan otomatis tindakan pengguna dan basis data</p>
            </div>
            <Link href="/admin/logs" className="panel-link-btn">
              Semua Riwayat
            </Link>
          </div>
          {recentLogsRes.rows.length === 0 ? (
            <div className="empty-state-box">
              <div className="empty-state-title">Belum ada aktivitas tercatat</div>
            </div>
          ) : (
            <ul className="activity-feed">
              {recentLogsRes.rows.map((log) => (
                <li key={log.id_log} className="activity-row">
                  <div className="user-avatar-sm" aria-hidden="true">
                    {getInitials(log.nama_lengkap ?? "S")}
                  </div>
                  <div style={{ flex: 1, minWidth: 0 }}>
                    <div style={{ display: "flex", justifyContent: "space-between", gap: "0.5rem", flexWrap: "wrap" }}>
                      <span style={{ fontWeight: 800, fontSize: "0.9rem" }}>
                        {log.nama_lengkap ?? "Sistem Basis Data"}
                      </span>
                      <span style={{ fontSize: "0.78rem", color: "var(--text-muted)", fontWeight: 600 }}>
                        {formatRelativeTimeId(log.waktu)}
                      </span>
                    </div>
                    <p className="activity-desc">{log.deskripsi}</p>
                    <span className="activity-tag">{log.aksi}</span>
                  </div>
                </li>
              ))}
            </ul>
          )}
        </section>
      </div>
    </AppShell>
  );
}
