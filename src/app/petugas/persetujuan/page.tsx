import Link from "next/link";
import { setujuiPeminjamanAction, tolakPeminjamanAction } from "@/app/actions";
import { AppShell } from "@/components/AppShell";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import { formatDateId, formatTodayHeader, resolveImageUrl } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PetugasPersetujuanPage({
  searchParams,
}: {
  searchParams: Promise<{ q?: string; page?: string }>;
}) {
  const user = await requireRole("petugas");
  const flash = await getFlash();
  const params = await searchParams;

  const q = (params.q ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 10;

  const vals: unknown[] = [];
  const searchCond = q
    ? (vals.push(`%${q}%`),
      `AND (u.nama_lengkap ILIKE $1 OR u.username ILIKE $1 OR a.nama_alat ILIKE $1 OR a.kode_alat ILIKE $1)`)
    : "";

  const [countRes, listRes] = await Promise.all([
    query<{ total: string }>(
      `SELECT COUNT(*)::text AS total
       FROM peminjaman p
       LEFT JOIN users u ON u.id_user = p.id_user
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       WHERE p.status = 'Pending' ${searchCond}`,
      vals
    ),
    query<{
      id_peminjaman: string;
      jumlah_pinjam: number;
      tgl_pinjam: string;
      tgl_rencana_kembali: string;
      keperluan: string | null;
      nama_lengkap: string | null;
      username: string | null;
      nama_alat: string | null;
      stok_tersedia: number | null;
      nama_kategori: string | null;
    }>(
      `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali, p.keperluan,
              u.nama_lengkap, u.username, a.nama_alat, a.stok_tersedia, k.nama_kategori
       FROM peminjaman p
       LEFT JOIN users u ON u.id_user = p.id_user
       LEFT JOIN alat a ON a.id_alat = p.id_alat
       LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
       WHERE p.status = 'Pending' ${searchCond}
       ORDER BY p.id_peminjaman ASC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
  ]);

  const total = Number(countRes.rows[0]?.total ?? 0);

  return (
    <AppShell user={user} title="Persetujuan Peminjaman" todayLabel={formatTodayHeader()} flash={flash}>
      <div style={{ marginBottom: "1.2rem" }}>
        <h2 style={{ fontSize: "1.35rem" }}>Verifikasi Permohonan Peminjaman Masuk</h2>
        <p style={{ fontSize: "0.9rem", color: "var(--text-muted)" }}>
          Menyetujui pengajuan akan langsung memotong stok tersedia melalui Trigger PostgreSQL dan mencatat log audit.
        </p>
      </div>

      <form method="GET" className="filter-toolbar">
        <input type="search" name="q" defaultValue={q} placeholder="Cari peminjam atau alat..." className="input-control" style={{ flex: "1 1 260px" }} />
        <button type="submit" className="btn-primary-action">Cari</button>
        {q && <Link href="/petugas/persetujuan" className="btn-outline-action">Reset</Link>}
      </form>

      <section className="workspace-panel">
        <div className="table-wrap">
          <table className="table-clean">
            <thead>
              <tr>
                <th>Alat &amp; Stok Saat Ini</th>
                <th>Peminjam &amp; Keperluan</th>
                <th>Jadwal Pinjam</th>
                <th style={{ textAlign: "right" }}>Keputusan Verifikasi</th>
              </tr>
            </thead>
            <tbody>
              {listRes.rows.length === 0 ? (
                <tr>
                  <td colSpan={4}>
                    <div className="empty-state-box">
                      <div className="empty-state-title">Tidak ada pengajuan yang menunggu</div>
                      <p className="empty-state-desc">Seluruh permohonan peminjaman saat ini sudah selesai ditinjau.</p>
                    </div>
                  </td>
                </tr>
              ) : (
                listRes.rows.map((p) => {
                  const idNum = Number(p.id_peminjaman);
                  return (
                    <tr key={p.id_peminjaman}>
                      <td>
                        <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                          <img src={resolveImageUrl(p.nama_alat ?? "", p.nama_kategori ?? "")} alt={p.nama_alat ?? "Alat"} width={50} height={50} className="item-thumb" />
                          <div>
                            <div className="table-primary-text">{p.nama_alat ?? "-"}</div>
                            <div className="table-secondary-text">
                              Diminta: <strong>{p.jumlah_pinjam} unit</strong> | Stok siap: <strong>{p.stok_tersedia ?? 0}</strong>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td style={{ maxWidth: 320 }}>
                        <div style={{ fontWeight: 800 }}>{p.nama_lengkap ?? "-"}</div>
                        <div className="table-secondary-text">{p.keperluan ?? "Keperluan kegiatan sekolah"}</div>
                      </td>
                      <td className="tabular-nums">
                        <div style={{ fontWeight: 700 }}>{formatDateId(p.tgl_pinjam)}</div>
                        <div className="table-secondary-text">Kembali: {formatDateId(p.tgl_rencana_kembali)}</div>
                      </td>
                      <td style={{ textAlign: "right" }}>
                        <div style={{ display: "inline-flex", flexWrap: "wrap", justifyContent: "flex-end", gap: "0.45rem" }}>
                          <form action={setujuiPeminjamanAction.bind(null, idNum, "/petugas/persetujuan")}>
                            <button type="submit" className="btn-approve-row">Setujui</button>
                          </form>
                          <form action={tolakPeminjamanAction.bind(null, idNum)} style={{ display: "inline-flex", gap: "0.35rem" }}>
                            <input
                              type="text"
                              name="alasan"
                              placeholder="Alasan tolak (opsional)"
                              className="input-control"
                              style={{ minHeight: 38, width: 170, fontSize: "0.8rem", padding: "0.3rem 0.6rem" }}
                            />
                            <button type="submit" className="btn-danger-row">Tolak</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
        <Pagination basePath="/petugas/persetujuan" currentPage={page} totalItems={total} perPage={perPage} queryParams={{ q }} />
      </section>
    </AppShell>
  );
}
