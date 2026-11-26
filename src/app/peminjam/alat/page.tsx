import Link from "next/link";
import { AppShell } from "@/components/AppShell";
import { Pagination } from "@/components/Pagination";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { getFlash } from "@/lib/flash";
import {
  DAFTAR_RUANGAN,
  formatRupiah,
  formatTodayHeader,
  resolveImageUrl,
  resolveRuangan,
} from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PeminjamAlatCatalogPage({
  searchParams,
}: {
  searchParams: Promise<{
    q?: string;
    id_kategori?: string;
    ruangan?: string;
    ketersediaan?: string;
    page?: string;
  }>;
}) {
  const user = await requireRole("peminjam");
  const flash = await getFlash();
  const params = await searchParams;

  const q = (params.q ?? "").trim();
  const idKategori = (params.id_kategori ?? "").trim();
  const ruangan = (params.ruangan ?? "").trim();
  const ketersediaan = (params.ketersediaan ?? "").trim();
  const page = Math.max(1, parseInt(params.page ?? "1", 10) || 1);
  const perPage = 12;

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (q) {
    vals.push(`%${q}%`);
    conds.push(
      `(a.nama_alat ILIKE $${vals.length} OR a.kode_alat ILIKE $${vals.length} OR k.nama_kategori ILIKE $${vals.length})`
    );
  }
  if (idKategori) {
    vals.push(Number(idKategori));
    conds.push(`a.id_kategori = $${vals.length}`);
  }
  if (ruangan) {
    if (ruangan.includes("Multimedia")) conds.push("k.nama_kategori ILIKE '%Multimedia%'");
    else if (ruangan.includes("Laboratorium")) conds.push("(k.nama_kategori ILIKE '%Laboratorium%' OR k.nama_kategori ILIKE '%IPA%')");
    else if (ruangan.includes("Olahraga")) conds.push("(k.nama_kategori ILIKE '%Olahraga%' OR k.nama_kategori ILIKE '%Penjaskes%')");
    else if (ruangan.includes("Kesenian")) conds.push("(k.nama_kategori ILIKE '%Kesenian%' OR k.nama_kategori ILIKE '%Upacara%')");
  }
  if (ketersediaan === "tersedia") {
    conds.push("a.stok_tersedia > 0");
  } else if (ketersediaan === "habis") {
    conds.push("a.stok_tersedia <= 0");
  }

  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";

  const [totalAllRes, filteredCountRes, alatRes, katRes] = await Promise.all([
    query<{ total: string }>("SELECT COUNT(*)::text AS total FROM alat"),
    query<{ total: string }>(
      `SELECT COUNT(*)::text AS total FROM alat a LEFT JOIN kategori k ON k.id_kategori = a.id_kategori ${whereSql}`,
      vals
    ),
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
       ORDER BY a.nama_alat ASC
       LIMIT $${vals.length + 1} OFFSET $${vals.length + 2}`,
      [...vals, perPage, (page - 1) * perPage]
    ),
    query<{ id_kategori: string; nama_kategori: string; alat_count: string }>(`
      SELECT k.id_kategori, k.nama_kategori, COUNT(a.id_alat)::text AS alat_count
      FROM kategori k
      LEFT JOIN alat a ON a.id_kategori = k.id_kategori
      GROUP BY k.id_kategori
      ORDER BY k.nama_kategori ASC
    `),
  ]);

  const totalSemuaAlat = Number(totalAllRes.rows[0]?.total ?? 0);
  const totalFiltered = Number(filteredCountRes.rows[0]?.total ?? 0);

  const catHref = (katId: string) => {
    const sp = new URLSearchParams();
    if (q) sp.set("q", q);
    if (katId) sp.set("id_kategori", katId);
    if (ruangan) sp.set("ruangan", ruangan);
    if (ketersediaan) sp.set("ketersediaan", ketersediaan);
    return `/peminjam/alat${sp.toString() ? `?${sp.toString()}` : ""}`;
  };

  return (
    <AppShell user={user} title="Katalog Alat Sekolah" todayLabel={formatTodayHeader()} flash={flash}>
      <div className="catalog-hero-banner">
        <div>
          <span className="editorial-overline">Katalog Inventaris</span>
          <h2 className="section-title" style={{ fontSize: "1.75rem" }}>Daftar Inventaris Alat Sekolah</h2>
          <p className="section-subtitle" style={{ fontSize: "0.94rem" }}>
            Cari peralatan praktik berdasarkan kategori, lokasi ruang penyimpanan, dan status stok siap pinjam.
          </p>
        </div>
        <div className="catalog-banner-art">
          <img
            src="/images/katalog-banner-3d.jpg"
            alt="Ilustrasi 3D peralatan inventaris SMK Telekomunikasi DU"
            width={560}
            height={315}
          />
        </div>
      </div>

      <form method="GET" className="catalog-filter-bar">
        {idKategori && <input type="hidden" name="id_kategori" value={idKategori} />}
        <div className="search-box-modern">
          <svg className="search-box-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="11" cy="11" r="7" stroke="currentColor" strokeWidth="2.2" />
            <path d="M16.5 16.5L20.5 20.5" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
          </svg>
          <input
            type="search"
            name="q"
            defaultValue={q}
            placeholder="Cari nama alat, kode, atau kategori..."
            className="search-input-modern"
          />
        </div>

        <select name="ruangan" defaultValue={ruangan} className="select-modern">
          <option value="">Semua Ruangan</option>
          {DAFTAR_RUANGAN.map((r) => (
            <option key={r} value={r}>{r}</option>
          ))}
        </select>

        <select name="ketersediaan" defaultValue={ketersediaan} className="select-modern">
          <option value="">Semua Ketersediaan</option>
          <option value="tersedia">Tersedia (Siap Pinjam)</option>
          <option value="habis">Stok Habis</option>
        </select>

        <button type="submit" className="btn-primary-action">Filter</button>
      </form>

      <div className="catalog-workspace">
        <aside className="catalog-sidebar" aria-label="Filter Kategori">
          <h3 className="sidebar-heading">Filter Kategori</h3>
          <div className="cat-filter-list">
            <Link href={catHref("")} className={`cat-filter-btn ${idKategori === "" ? "is-active" : ""}`}>
              <span style={{ display: "inline-flex", alignItems: "center", gap: "0.55rem", minWidth: 0, overflow: "hidden" }}>
                <span className="cat-radio-dot" aria-hidden="true" />
                <span style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>Semua Kategori</span>
              </span>
              <span className="cat-count-pill">{totalSemuaAlat}</span>
            </Link>
            {katRes.rows.map((kat) => (
              <Link
                key={kat.id_kategori}
                href={catHref(kat.id_kategori)}
                className={`cat-filter-btn ${idKategori === String(kat.id_kategori) ? "is-active" : ""}`}
              >
                <span style={{ display: "inline-flex", alignItems: "center", gap: "0.55rem", minWidth: 0, overflow: "hidden" }}>
                  <span className="cat-radio-dot" aria-hidden="true" />
                  <span style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{kat.nama_kategori}</span>
                </span>
                <span className="cat-count-pill">{kat.alat_count}</span>
              </Link>
            ))}
          </div>

          <div style={{ marginTop: "1.1rem", paddingTop: "0.95rem", borderTop: "1px solid var(--border-soft)" }}>
            <Link href="/peminjam/alat" className="btn-outline-action" style={{ width: "100%", fontSize: "0.84rem" }}>
              Reset Semua Filter
            </Link>
          </div>
        </aside>

        <div>
          <div className="catalog-meta-strip">
            <span>Menampilkan <strong>{alatRes.rows.length}</strong> dari {totalFiltered} peralatan sesuai filter</span>
          </div>

          {alatRes.rows.length === 0 ? (
            <div className="empty-catalog-state">
              <h3 style={{ fontSize: "1.1rem", marginBottom: "0.35rem" }}>Alat tidak ditemukan</h3>
              <p style={{ color: "var(--text-muted)", marginBottom: "1rem" }}>
                Ubah kata kunci pencarian atau atur ulang filter kategori dan ruangan.
              </p>
              <Link href="/peminjam/alat" className="btn-primary-action">Tampilkan Semua Alat</Link>
            </div>
          ) : (
            <div className="product-grid">
              {alatRes.rows.map((alat) => {
                const kat = alat.nama_kategori ?? "Umum";
                const ready = alat.stok_tersedia > 0;
                return (
                  <article className="product-card" key={alat.id_alat}>
                    <div className="product-media">
                      <img src={resolveImageUrl(alat.nama_alat, kat)} alt={alat.nama_alat} width={480} height={315} loading="lazy" className="product-img" />
                      <span className={`badge-avail ${ready ? "is-ready" : "is-empty"}`}>
                        {ready ? "Tersedia" : "Stok Habis"}
                      </span>
                      <span className="badge-code-chip">{alat.kode_alat}</span>
                    </div>
                    <div className="product-body">
                      <div className="product-room-tag">{resolveRuangan(kat, alat.nama_alat)}</div>
                      <h3 className="product-title">{alat.nama_alat}</h3>
                      <div className="product-specs-box">
                        <div className="spec-line">
                          <span className="spec-k">Stok Tersedia</span>
                          <span className="spec-v font-mono">{alat.stok_tersedia} / {alat.stok_total} Unit</span>
                        </div>
                        <div className="spec-line">
                          <span className="spec-k">Kondisi Barang</span>
                          <span className="spec-v" style={{ color: alat.kondisi === "Baik" ? "#065F46" : "#92400E" }}>
                            {alat.kondisi}
                          </span>
                        </div>
                        <div className="spec-line">
                          <span className="spec-k">Denda Harian</span>
                          <span className="spec-v font-mono" style={{ color: "#991B1B" }}>
                            {formatRupiah(alat.denda_per_hari)}/hari
                          </span>
                        </div>
                      </div>
                      <div className="product-footer-row">
                        <span className="cat-pill-soft" title={kat}>{kat}</span>
                        {ready ? (
                          <Link href={`/peminjam/pinjam/tambah?id_alat=${alat.id_alat}`} className="btn-borrow-card">
                            Pinjam
                          </Link>
                        ) : (
                          <span className="status-chip err">Dipinjam</span>
                        )}
                      </div>
                    </div>
                  </article>
                );
              })}
            </div>
          )}

          <div style={{ marginTop: "1.25rem", background: "#FFFFFF", borderRadius: 14, border: "1px solid var(--border)" }}>
            <Pagination
              basePath="/peminjam/alat"
              currentPage={page}
              totalItems={totalFiltered}
              perPage={perPage}
              queryParams={{ q, id_kategori: idKategori, ruangan, ketersediaan }}
            />
          </div>
        </div>
      </div>
    </AppShell>
  );
}
