import Link from "next/link";
import { deleteUserAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { ConfirmActionButton } from "@/components/ConfirmActionButton";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatDateId, formatTodayHeader, getInitials, roleLabelId } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminUsersIndexPage({
  searchParams,
}: {
  searchParams: Promise<{ q?: string; role?: string; page?: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const params = await searchParams;

  const q = (params.q ?? "").trim();
  const role = (params.role ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (q) {
    vals.push(`%${q}%`);
    conds.push(`(nama_lengkap ILIKE $${vals.length} OR username ILIKE $${vals.length})`);
  }
  if (role) {
    vals.push(role);
    conds.push(`role = $${vals.length}`);
  }

  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";

  const [countRes, listRes] = await Promise.all([
    query<{ total: string }>(`SELECT COUNT(*)::text AS total FROM users ${whereSql}`, vals),
    query<{ id_user: string; nama_lengkap: string; username: string; role: string; created_at: string }>(
      `SELECT id_user, nama_lengkap, username, role, created_at
       FROM users ${whereSql}
       ORDER BY id_user DESC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const total = Number(countRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Hak Akses Pengguna" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "1rem", flexWrap: "wrap", marginBottom: "1.2rem" }}>
        <div>
          <h2 style={{ fontSize: "1.35rem" }}>Manajemen Akun Pengguna</h2>
          <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
            Kelola akun Administrator, Petugas Sarpras, serta Siswa dan Guru peminjam.
          </p>
        </div>
        <Link href="/admin/users/create" className="btn-primary-action">
          + Tambah Pengguna
        </Link>
      </div>

      <form method="GET" className="filter-toolbar">
        <input type="search" name="q" defaultValue={q} placeholder="Cari nama lengkap atau username..." className="input-control" style={{ flex: "1 1 240px" }} />
        <select name="role" defaultValue={role} className="select-control" style={{ flex: "0 1 190px" }}>
          <option value="">Semua Peran</option>
          <option value="admin">Administrator</option>
          <option value="petugas">Petugas Sarpras</option>
          <option value="peminjam">Peminjam (Siswa/Guru)</option>
        </select>
        <button type="submit" className="btn-primary-action">Filter</button>
        {(q || role) && <Link href="/admin/users" className="btn-outline-action">Reset</Link>}
      </form>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Nama &amp; Username</th>
                <th>Peran Akses</th>
                <th>Terdaftar Sejak</th>
                <th style={{ textAlign: "right" }}>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.map((u) => {
                const idNum = Number(u.id_user);
                const roleBadge =
                  u.role === "admin"
                    ? "badge-role-admin"
                    : u.role === "petugas"
                    ? "badge-role-petugas"
                    : "badge-role-peminjam";
                return (
                  <tr key={u.id_user}>
                    <td>
                      <div style={{ display: "flex", alignItems: "center", gap: "0.7rem" }}>
                        <div className="user-avatar-sm" aria-hidden="true">{getInitials(u.nama_lengkap)}</div>
                        <div>
                          <div className="table-primary-text">{u.nama_lengkap}</div>
                          <div className="font-mono" style={{ fontSize: "0.76rem", color: "var(--text-muted)" }}>
                            @{u.username}
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span className={`badge-pill-soft ${roleBadge}`}>{roleLabelId(u.role)}</span>
                    </td>
                    <td className="tabular-nums">{formatDateId(u.created_at)}</td>
                    <td style={{ textAlign: "right", whiteSpace: "nowrap" }}>
                      <div style={{ display: "inline-flex", gap: "0.45rem" }}>
                        <Link href={`/admin/users/${idNum}/edit`} className="btn-table-action">Edit</Link>
                        {idNum !== user.id_user && (
                          <ConfirmActionButton
                            action={deleteUserAction.bind(null, idNum)}
                            confirmMessage={`Hapus akun "${u.nama_lengkap}"?`}
                            label="Hapus"
                          />
                        )}
                      </div>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
        <Pagination basePath="/admin/users" currentPage={page} totalItems={total} perPage={perPage} queryParams={{ q, role }} />
      </section>
    </AppShell>
  );
}
