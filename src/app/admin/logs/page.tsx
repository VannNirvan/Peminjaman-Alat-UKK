import Link from "next/link";
import { AppShell } from "@/components/AppShell";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatDateId, formatTodayHeader, getInitials } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminLogsIndexPage({
  searchParams,
}: {
  searchParams: Promise<{ q?: string; tgl_mulai?: string; tgl_selesai?: string; page?: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const params = await searchParams;

  const q = (params.q ?? "").trim();
  const tglMulai = (params.tgl_mulai ?? "").trim();
  const tglSelesai = (params.tgl_selesai ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 15;

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (q) {
    vals.push(`%${q}%`);
    conds.push(
      `(l.aksi ILIKE $${vals.length} OR l.deskripsi ILIKE $${vals.length} OR u.nama_lengkap ILIKE $${vals.length} OR u.username ILIKE $${vals.length})`
    );
  }
  if (tglMulai) {
    vals.push(tglMulai);
    conds.push(`l.waktu::date >= $${vals.length}`);
  }
  if (tglSelesai) {
    vals.push(tglSelesai);
    conds.push(`l.waktu::date <= $${vals.length}`);
  }

  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";

  const [countRes, listRes] = await Promise.all([
    query<{ total: string }>(
      `SELECT COUNT(*)::text AS total FROM log_aktivitas l LEFT JOIN users u ON u.id_user = l.id_user ${whereSql}`,
      vals
    ),
    query<{
      id_log: string;
      aksi: string;
      deskripsi: string;
      waktu: string;
      nama_lengkap: string | null;
      username: string | null;
    }>(
      `SELECT l.id_log, l.aksi, l.deskripsi, l.waktu, u.nama_lengkap, u.username
       FROM log_aktivitas l
       LEFT JOIN users u ON u.id_user = l.id_user
       ${whereSql}
       ORDER BY l.id_log DESC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const total = Number(countRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Riwayat Aktivitas" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ marginBottom: "1.2rem" }}>
        <h2 style={{ fontSize: "1.35rem" }}>Audit Trail &amp; Log Aktivitas Sistem</h2>
        <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
          Rekaman kronologis seluruh tindakan pengguna serta pemicu otomatis basis data.
        </p>
      </div>

      <form method="GET" className="filter-toolbar">
        <input type="search" name="q" defaultValue={q} placeholder="Cari aksi, deskripsi, atau pengguna..." className="input-control" style={{ flex: "1 1 240px" }} />
        <input type="date" name="tgl_mulai" defaultValue={tglMulai} className="input-control" style={{ flex: "0 1 170px" }} aria-label="Tanggal mulai" />
        <input type="date" name="tgl_selesai" defaultValue={tglSelesai} className="input-control" style={{ flex: "0 1 170px" }} aria-label="Tanggal selesai" />
        <button type="submit" className="btn-primary-action">Filter</button>
        {(q || tglMulai || tglSelesai) && <Link href="/admin/logs" className="btn-outline-action">Reset</Link>}
      </form>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Pengguna</th>
                <th>Aksi</th>
                <th>Deskripsi Detail</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={4}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Tidak ada catatan log pada periode ini</div>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((log) => (
                  <tr key={log.id_log}>
                    <td className="tabular-nums" style={{ whiteSpace: "nowrap", fontSize: "0.85rem" }}>
                      {formatDateId(log.waktu)}
                    </td>
                    <td>
                      <div style={{ display: "flex", alignItems: "center", gap: "0.6rem" }}>
                        <div className="user-avatar-sm" aria-hidden="true">{getInitials(log.nama_lengkap ?? "S")}</div>
                        <div>
                          <div style={{ fontWeight: 700 }}>{log.nama_lengkap ?? "Sistem Basis Data"}</div>
                          <div className="table-secondary-text">{log.username ? `@${log.username}` : "Trigger SQL"}</div>
                        </div>
                      </div>
                    </td>
                    <td><span className="activity-tag">{log.aksi}</span></td>
                    <td style={{ color: "var(--text-secondary)" }}>{log.deskripsi}</td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
        <Pagination
          basePath="/admin/logs"
          currentPage={page}
          totalItems={total}
          perPage={perPage}
          queryParams={{ q, tgl_mulai: tglMulai, tgl_selesai: tglSelesai }}
        />
      </section>
    </AppShell>
  );
}
