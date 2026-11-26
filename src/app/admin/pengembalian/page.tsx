import Link from "next/link";
import { deletePengembalianAdminAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { ConfirmActionButton } from "@/components/ConfirmActionButton";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatDateId, formatRupiah, formatTodayHeader, resolveImageUrl } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminPengembalianIndexPage({
  searchParams,
}: {
  searchParams: Promise<{ q?: string; kondisi?: string; page?: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const params = await searchParams;

  const q = (params.q ?? "").trim();
  const kondisi = (params.kondisi ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (kondisi) {
    vals.push(kondisi);
    conds.push(`pg.kondisi_kembali = $${vals.length}`);
  }
  if (q) {
    vals.push(`%${q}%`);
    conds.push(
      `(u.nama_lengkap ILIKE $${vals.length} OR u.username ILIKE $${vals.length} OR a.nama_alat ILIKE $${vals.length} OR a.kode_alat ILIKE $${vals.length})`
    );
  }
  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";

  const [countRes, listRes] = await Promise.all([
    query<{ total: string }>(
      `SELECT COUNT(*)::text AS total
       FROM pengembalian pg
       LEFT JOIN peminjaman pm ON pm.id_peminjaman = pg.id_peminjaman
       LEFT JOIN users u ON u.id_user = pm.id_user
       LEFT JOIN alat a ON a.id_alat = pm.id_alat
       ${whereSql}`,
      vals
    ),
    query<{
      id_pengembalian: string;
      id_peminjaman: string;
      tgl_kembali_aktual: string;
      terlambat_hari: number;
      total_denda: string;
      kondisi_kembali: string;
      catatan: string | null;
      jumlah_pinjam: number | null;
      nama_lengkap: string | null;
      nama_alat: string | null;
      nama_kategori: string | null;
    }>(
      `SELECT pg.*, pm.jumlah_pinjam, u.nama_lengkap, a.nama_alat, k.nama_kategori
       FROM pengembalian pg
       LEFT JOIN peminjaman pm ON pm.id_peminjaman = pg.id_peminjaman
       LEFT JOIN users u ON u.id_user = pm.id_user
       LEFT JOIN alat a ON a.id_alat = pm.id_alat
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       ${whereSql}
       ORDER BY pg.id_pengembalian DESC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const total = Number(countRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Pengembalian & Denda" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "1rem", flexWrap: "wrap", marginBottom: "1.2rem" }}>
        <div>
          <h2 style={{ fontSize: "1.35rem" }}>Data Pengembalian &amp; Pembayaran Denda</h2>
          <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
            Catatan pengembalian fisik peralatan, keterlambatan hari, kondisi barang, dan total denda otomatis.
          </p>
        </div>
        <Link href="/admin/pengembalian/create" className="btn-primary-action">
          + Catat Pengembalian Baru
        </Link>
      </div>

      <form method="GET" className="filter-toolbar">
        <input type="search" name="q" defaultValue={q} placeholder="Cari peminjam atau nama alat..." className="input-control" style={{ flex: "1 1 240px" }} />
        <select name="kondisi" defaultValue={kondisi} className="select-control" style={{ flex: "0 1 190px" }}>
          <option value="">Semua Kondisi Kembali</option>
          <option value="Baik">Baik</option>
          <option value="Rusak Ringan">Rusak Ringan</option>
          <option value="Rusak Berat">Rusak Berat</option>
        </select>
        <button type="submit" className="btn-primary-action">Filter</button>
        {(q || kondisi) && <Link href="/admin/pengembalian" className="btn-outline-action">Reset</Link>}
      </form>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Alat &amp; Peminjam</th>
                <th>Tgl Aktual</th>
                <th>Keterlambatan</th>
                <th>Kondisi</th>
                <th>Total Denda</th>
                <th style={{ textAlign: "right" }}>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={6}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Belum ada data pengembalian</div>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((row) => {
                  const idNum = Number(row.id_pengembalian);
                  const denda = Number(row.total_denda);
                  return (
                    <tr key={row.id_pengembalian}>
                      <td>
                        <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                          <img
                            src={resolveImageUrl(row.nama_alat ?? "", row.nama_kategori ?? "")}
                            alt={row.nama_alat ?? "Alat"}
                            width={48}
                            height={48}
                            className="item-thumb"
                          />
                          <div>
                            <div className="table-primary-text">{row.nama_alat ?? "-"}</div>
                            <div className="table-secondary-text">
                              {row.nama_lengkap ?? "-"} ({row.jumlah_pinjam ?? 1} unit)
                            </div>
                          </div>
                        </div>
                      </td>
                      <td className="tabular-nums">{formatDateId(row.tgl_kembali_aktual)}</td>
                      <td>
                        {row.terlambat_hari > 0 ? (
                          <span className="badge-pill-soft badge-status-ditolak">{row.terlambat_hari} Hari</span>
                        ) : (
                          <span className="badge-pill-soft badge-status-disetujui">Tepat Waktu</span>
                        )}
                      </td>
                      <td>
                        <span
                          className={`badge-pill-soft ${
                            row.kondisi_kembali === "Baik" ? "badge-status-disetujui" : "badge-status-pending"
                          }`}
                        >
                          {row.kondisi_kembali}
                        </span>
                      </td>
                      <td className="font-mono" style={{ color: denda > 0 ? "#991B1B" : "#065F46", fontWeight: 800 }}>
                        {formatRupiah(denda)}
                      </td>
                      <td style={{ textAlign: "right", whiteSpace: "nowrap" }}>
                        <div style={{ display: "inline-flex", gap: "0.4rem" }}>
                          <Link href={`/admin/pengembalian/${idNum}/edit`} className="btn-table-action">Edit</Link>
                          <ConfirmActionButton
                            action={deletePengembalianAdminAction.bind(null, idNum)}
                            confirmMessage={`Hapus pengembalian #${idNum}? Status peminjaman akan kembali ke Disetujui.`}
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
        <Pagination basePath="/admin/pengembalian" currentPage={page} totalItems={total} perPage={perPage} queryParams={{ q, kondisi }} />
      </section>
    </AppShell>
  );
}
