import Link from "next/link";
import { deleteAlatAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { ConfirmActionButton } from "@/components/ConfirmActionButton";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatRupiah, formatTodayHeader, resolveImageUrl, resolveRuangan } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function AdminAlatIndexPage({
  searchParams,
}: {
  searchParams: Promise<{ q?: string; id_kategori?: string; kondisi?: string; page?: string }>;
}) {
  const user = await requireRole("admin");
  const flash = await getFlash();
  const params = await searchParams;

  const q = (params.q ?? "").trim();
  const idKategori = (params.id_kategori ?? "").trim();
  const kondisi = (params.kondisi ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (q) {
    vals.push(`%${q}%`);
    conds.push(`(a.nama_alat ILIKE $${vals.length} OR a.kode_alat ILIKE $${vals.length})`);
  }
  if (idKategori) {
    vals.push(Number(idKategori));
    conds.push(`a.id_kategori = $${vals.length}`);
  }
  if (kondisi) {
    vals.push(kondisi);
    conds.push(`a.kondisi = $${vals.length}`);
  }

  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";

  const [countRes, listRes, katRes] = await Promise.all([
    query<{ total: string }>(`SELECT COUNT(*)::text AS total FROM alat a ${whereSql}`, vals),
    query<{
      id_alat: string;
      kode_alat: string;
      nama_alat: string;
      stok_total: number;
      stok_tersedia: number;
      denda_per_hari: string;
      kondisi: string;
      nama_kategori: string | null;
    }>(
      `SELECT a.id_alat, a.kode_alat, a.nama_alat, a.stok_total, a.stok_tersedia, a.denda_per_hari, a.kondisi, k.nama_kategori
       FROM alat a
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       ${whereSql}
       ORDER BY a.id_alat DESC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
    query<{ id_kategori: string; nama_kategori: string }>(
      "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC"
    ),
  ]);

  const total = Number(countRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Inventaris Alat Sekolah" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: "1rem", flexWrap: "wrap", marginBottom: "1.2rem" }}>
        <div>
          <h2 style={{ fontSize: "1.35rem" }}>Master Data Inventaris Alat</h2>
          <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
            Kelola katalog alat, kapasitas stok unit, kondisi barang, dan tarif denda harian sekolah.
          </p>
        </div>
        <Link href="/admin/alat/create" className="btn-primary-action">
          + Tambah Alat Baru
        </Link>
      </div>

      <form method="GET" className="filter-toolbar">
        <input
          type="search"
          name="q"
          defaultValue={q}
          placeholder="Cari nama alat atau kode..."
          className="input-control"
          style={{ flex: "1 1 220px" }}
        />
        <select name="id_kategori" defaultValue={idKategori} className="select-control" style={{ flex: "0 1 220px" }}>
          <option value="">Semua Kategori</option>
          {katRes.rows.map((k) => (
            <option key={k.id_kategori} value={k.id_kategori}>
              {k.nama_kategori}
            </option>
          ))}
        </select>
        <select name="kondisi" defaultValue={kondisi} className="select-control" style={{ flex: "0 1 180px" }}>
          <option value="">Semua Kondisi</option>
          <option value="Baik">Baik</option>
          <option value="Rusak Ringan">Rusak Ringan</option>
          <option value="Rusak Berat">Rusak Berat</option>
        </select>
        <button type="submit" className="btn-primary-action">
          Terapkan Filter
        </button>
        {(q || idKategori || kondisi) && (
          <Link href="/admin/alat" className="btn-outline-action">
            Reset
          </Link>
        )}
      </form>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Barang &amp; Kode</th>
                <th>Kategori &amp; Ruangan</th>
                <th>Stok Unit</th>
                <th>Kondisi</th>
                <th>Denda / Hari</th>
                <th style={{ textAlign: "right" }}>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={6}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Data alat tidak ditemukan</div>
                      <p className="empty-state-desc">Ubah kata kunci pencarian atau tambahkan peralatan baru ke inventaris.</p>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((item) => {
                  const idNum = Number(item.id_alat);
                  const kat = item.nama_kategori ?? "Umum";
                  return (
                    <tr key={item.id_alat}>
                      <td>
                        <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                          <img
                            src={resolveImageUrl(item.nama_alat, kat)}
                            alt={item.nama_alat}
                            width={50}
                            height={50}
                            className="item-thumb"
                          />
                          <div>
                            <div className="table-primary-text">{item.nama_alat}</div>
                            <div className="font-mono" style={{ fontSize: "0.76rem", color: "var(--primary)" }}>
                              {item.kode_alat}
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div style={{ fontWeight: 700 }}>{kat}</div>
                        <div className="table-secondary-text">{resolveRuangan(kat, item.nama_alat)}</div>
                      </td>
                      <td className="font-mono">
                        <span style={{ color: item.stok_tersedia > 0 ? "#065F46" : "#991B1B", fontWeight: 800 }}>
                          {item.stok_tersedia}
                        </span>{" "}
                        / {item.stok_total} Unit
                      </td>
                      <td>
                        <span
                          className={`badge-pill-soft ${
                            item.kondisi === "Baik"
                              ? "badge-status-disetujui"
                              : item.kondisi === "Rusak Ringan"
                              ? "badge-status-pending"
                              : "badge-status-ditolak"
                          }`}
                        >
                          {item.kondisi}
                        </span>
                      </td>
                      <td className="font-mono" style={{ color: "#991B1B" }}>
                        {formatRupiah(item.denda_per_hari)}
                      </td>
                      <td style={{ textAlign: "right", whiteSpace: "nowrap" }}>
                        <div style={{ display: "inline-flex", gap: "0.45rem" }}>
                          <Link href={`/admin/alat/${idNum}/edit`} className="btn-table-action">
                            Edit
                          </Link>
                          <ConfirmActionButton
                            action={deleteAlatAction.bind(null, idNum)}
                            confirmMessage={`Hapus alat "${item.nama_alat}" dari inventaris?`}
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
          basePath="/admin/alat"
          currentPage={page}
          totalItems={total}
          perPage={perPage}
          queryParams={{ q, id_kategori: idKategori, kondisi }}
        />
      </section>
    </AppShell>
  );
}
