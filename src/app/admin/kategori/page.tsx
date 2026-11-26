import Link from "next/link";
import { deleteKategoriAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { ConfirmActionButton } from "@/components/ConfirmActionButton";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatTodayHeader } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminKategoriIndexPage({
  searchParams,
}: {
  searchParams: Promise<{ q?: string; page?: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const params = await searchParams;

  const q = (params.q ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const vals: unknown[] = [];
  const whereSql = q ? (vals.push(`%${q}%`), `WHERE k.nama_kategori ILIKE $1`) : "";

  const [countRes, listRes] = await Promise.all([
    query<{ total: string }>(`SELECT COUNT(*)::text AS total FROM kategori k ${whereSql}`, vals),
    query<{ id_kategori: string; nama_kategori: string; deskripsi: string | null; alat_count: string }>(
      `SELECT k.id_kategori, k.nama_kategori, k.deskripsi, COUNT(a.id_alat)::text AS alat_count
       FROM kategori k
       LEFT JOIN alat a ON a.id_kategori = k.id_kategori
       ${whereSql}
       GROUP BY k.id_kategori
       ORDER BY k.nama_kategori ASC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const total = Number(countRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Kategori Alat" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "1rem", flexWrap: "wrap", marginBottom: "1.2rem" }}>
        <div>
          <h2 style={{ fontSize: "1.35rem" }}>Pengelompokan Kategori &amp; Ruang</h2>
          <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
            Atur kategori peralatan sekolah agar pencarian inventaris lebih tertata.
          </p>
        </div>
        <Link href="/admin/kategori/create" className="btn-primary-action">
          + Tambah Kategori
        </Link>
      </div>

      <form method="GET" className="filter-toolbar">
        <input type="search" name="q" defaultValue={q} placeholder="Cari nama kategori..." className="input-control" style={{ flex: "1 1 260px" }} />
        <button type="submit" className="btn-primary-action">Cari</button>
        {q && <Link href="/admin/kategori" className="btn-outline-action">Reset</Link>}
      </form>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Jumlah Alat</th>
                <th style={{ textAlign: "right" }}>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={4}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Kategori tidak ditemukan</div>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((kat) => {
                  const idNum = Number(kat.id_kategori);
                  return (
                    <tr key={kat.id_kategori}>
                      <td className="table-primary-text">{kat.nama_kategori}</td>
                      <td style={{ color: "var(--text-secondary)", maxWidth: 420 }}>{kat.deskripsi ?? "-"}</td>
                      <td>
                        <span className="badge-pill-soft badge-role-peminjam">{kat.alat_count} Jenis Alat</span>
                      </td>
                      <td style={{ textAlign: "right", whiteSpace: "nowrap" }}>
                        <div style={{ display: "inline-flex", gap: "0.45rem" }}>
                          <Link href={`/admin/kategori/${idNum}/edit`} className="btn-table-action">Edit</Link>
                          <ConfirmActionButton
                            action={deleteKategoriAction.bind(null, idNum)}
                            confirmMessage={`Hapus kategori "${kat.nama_kategori}"?`}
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
        <Pagination basePath="/admin/kategori" currentPage={page} totalItems={total} perPage={perPage} queryParams={{ q }} />
      </section>
    </AppShell>
  );
}
