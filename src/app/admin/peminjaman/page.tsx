import Link from "next/link";
import { deletePeminjamanAdminAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { ConfirmActionButton } from "@/components/ConfirmActionButton";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import {
  diffDaysFromToday,
  formatDateId,
  formatTodayHeader,
  resolveImageUrl,
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminPeminjamanIndexPage({
  searchParams,
}: {
  searchParams: Promise<{ status?: string; filter?: string; q?: string; page?: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const params = await searchParams;

  let activeStatus = (params.status ?? "").trim();
  if (!activeStatus && params.filter === "terlambat") {
    activeStatus = "Terlambat";
  }
  const q = (params.q ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (activeStatus === "Terlambat") {
    conds.push(`p.status = 'Disetujui' AND p.tgl_rencana_kembali < CURRENT_DATE`);
  } else if (activeStatus) {
    vals.push(activeStatus);
    conds.push(`p.status = $${vals.length}`);
  }

  if (q) {
    vals.push(`%${q}%`);
    conds.push(
      `(u.nama_lengkap ILIKE $${vals.length} OR u.username ILIKE $${vals.length} OR a.nama_alat ILIKE $${vals.length} OR a.kode_alat ILIKE $${vals.length})`
    );
  }

  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";
  const orderSql =
    activeStatus === "Terlambat" || activeStatus === "Disetujui"
      ? "ORDER BY p.tgl_rencana_kembali ASC"
      : "ORDER BY p.id_peminjaman DESC";

  const [countsRes, totalRes, listRes] = await Promise.all([
    query<{ semua: string; aktif: string; terlambat: string; pending: string; dikembalikan: string }>(`
      SELECT
        COUNT(*)::text AS semua,
        COUNT(*) FILTER (WHERE status = 'Disetujui')::text AS aktif,
        COUNT(*) FILTER (WHERE status = 'Disetujui' AND tgl_rencana_kembali < CURRENT_DATE)::text AS terlambat,
        COUNT(*) FILTER (WHERE status = 'Pending')::text AS pending,
        COUNT(*) FILTER (WHERE status = 'Dikembalikan')::text AS dikembalikan
      FROM peminjaman
    `),
    query<{ total: string }>(
      `SELECT COUNT(*)::text AS total
       FROM peminjaman p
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
      status: string;
      keperluan: string | null;
      nama_lengkap: string | null;
      username: string | null;
      nama_alat: string | null;
      kode_alat: string | null;
      nama_kategori: string | null;
    }>(
      `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali, p.status, p.keperluan,
              u.nama_lengkap, u.username, a.nama_alat, a.kode_alat, k.nama_kategori
       FROM peminjaman p
       LEFT JOIN users u ON u.id_user = p.id_user
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       ${whereSql}
       ${orderSql}
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const counts = countsRes.rows[0];
  const total = Number(totalRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Data Peminjaman" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "1rem", flexWrap: "wrap", marginBottom: "1.1rem" }}>
        <div>
          <h2 style={{ fontSize: "1.35rem" }}>Transaksi Sirkulasi Peminjaman</h2>
          <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
            Pantau barang belum kembali, permohonan menunggu persetujuan, serta riwayat seluruh peminjaman.
          </p>
        </div>
        <Link href="/admin/peminjaman/create" className="btn-primary-action">
          + Input Peminjaman Manual
        </Link>
      </div>

      <div className="filter-tabs-row">
        <Link href="/admin/peminjaman" className={`filter-tab-link ${activeStatus === "" ? "is-active" : ""}`}>
          Semua ({counts?.semua ?? 0})
        </Link>
        <Link
          href="/admin/peminjaman?status=Terlambat"
          className={`filter-tab-link is-danger ${activeStatus === "Terlambat" ? "is-active" : ""}`}
        >
          Belum Kembali / Terlambat ({counts?.terlambat ?? 0})
        </Link>
        <Link
          href="/admin/peminjaman?status=Disetujui"
          className={`filter-tab-link ${activeStatus === "Disetujui" ? "is-active" : ""}`}
        >
          Sedang Dipinjam ({counts?.aktif ?? 0})
        </Link>
        <Link
          href="/admin/peminjaman?status=Pending"
          className={`filter-tab-link ${activeStatus === "Pending" ? "is-active" : ""}`}
        >
          Pending ({counts?.pending ?? 0})
        </Link>
        <Link
          href="/admin/peminjaman?status=Dikembalikan"
          className={`filter-tab-link ${activeStatus === "Dikembalikan" ? "is-active" : ""}`}
        >
          Dikembalikan ({counts?.dikembalikan ?? 0})
        </Link>
      </div>

      <form method="GET" className="filter-toolbar">
        {activeStatus && <input type="hidden" name="status" value={activeStatus} />}
        <input type="search" name="q" defaultValue={q} placeholder="Cari peminjam, nama alat, atau kode..." className="input-control" style={{ flex: "1 1 260px" }} />
        <button type="submit" className="btn-primary-action">Cari</button>
        {(q || activeStatus) && <Link href="/admin/peminjaman" className="btn-outline-action">Reset</Link>}
      </form>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>ID &amp; Alat</th>
                <th>Peminjam</th>
                <th>Jadwal &amp; Batas</th>
                <th>Status</th>
                <th style={{ textAlign: "right" }}>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={5}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Tidak ada transaksi peminjaman pada filter ini</div>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((p) => {
                  const idNum = Number(p.id_peminjaman);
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
                  return (
                    <tr key={p.id_peminjaman} style={isOverdue ? { backgroundColor: "#FFFBFB" } : undefined}>
                      <td>
                        <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                          <img
                            src={resolveImageUrl(p.nama_alat ?? "", p.nama_kategori ?? "")}
                            alt={p.nama_alat ?? "Alat"}
                            width={48}
                            height={48}
                            className="item-thumb"
                          />
                          <div>
                            <div className="table-primary-text">
                              #{p.id_peminjaman} - {p.nama_alat ?? "Alat Dihapus"}
                            </div>
                            <div className="table-secondary-text">
                              {p.jumlah_pinjam} unit ({p.kode_alat ?? "-"})
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div style={{ fontWeight: 700 }}>{p.nama_lengkap ?? "-"}</div>
                        <div className="table-secondary-text">@{p.username ?? "-"}</div>
                      </td>
                      <td className="tabular-nums">
                        <div style={{ fontWeight: 700 }}>{formatDateId(p.tgl_pinjam)}</div>
                        <div className="table-secondary-text" style={isOverdue ? { color: "#991B1B" } : undefined}>
                          Batas: {formatDateId(p.tgl_rencana_kembali)}
                        </div>
                      </td>
                      <td>
                        <span className={`badge-pill-soft ${badgeClass}`}>
                          {isOverdue ? `Terlambat ${Math.abs(diff)} Hari` : p.status}
                        </span>
                      </td>
                      <td style={{ textAlign: "right", whiteSpace: "nowrap" }}>
                        <div style={{ display: "inline-flex", gap: "0.4rem" }}>
                          {p.status === "Disetujui" && (
                            <Link href={`/admin/pengembalian/create?id_peminjaman=${idNum}`} className="btn-approve-row">
                              Proses Kembali
                            </Link>
                          )}
                          <Link href={`/admin/peminjaman/${idNum}/edit`} className="btn-table-action">Edit</Link>
                          <ConfirmActionButton
                            action={deletePeminjamanAdminAction.bind(null, idNum)}
                            confirmMessage={`Hapus transaksi peminjaman #${idNum}?`}
                            label="Hapus"
                          />
                        </div>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
        <Pagination
          basePath="/admin/peminjaman"
          currentPage={page}
          totalItems={total}
          perPage={perPage}
          queryParams={{ status: activeStatus, q }}
        />
      </section>
    </AppShell>
  );
}
