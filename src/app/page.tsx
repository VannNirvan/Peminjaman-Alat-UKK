import { getSessionUser } from "@/lib/auth";
import { isDatabaseConfigured, query } from "@/lib/db";
import { resolveImageUrl, resolveRuangan } from "@/lib/helpers";
import {
  LandingClient,
  type LandingAlatItem,
  type LandingKategoriItem,
} from "@/components/LandingClient";

export const dynamic = "force-dynamic";

export default async function HomePage() {
  const user = await getSessionUser();

  let dbReady = false;
  let totalAlat = 0;
  let unitAktif = 0;
  let totalKategori = 0;
  let totalSelesai = 0;
  let totalTersedia = 0;
  let alatList: LandingAlatItem[] = [];
  let kategoriList: LandingKategoriItem[] = [];

  if (isDatabaseConfigured()) {
    try {
      const [statsRes, selesaiRes, katRes, alatRes] = await Promise.all([
        query<{
          total_alat: string;
          unit_aktif: string;
          total_tersedia: string;
        }>(`
          SELECT
            COUNT(*)::text AS total_alat,
            COALESCE(SUM(stok_tersedia), 0)::text AS unit_aktif,
            COUNT(*) FILTER (WHERE stok_tersedia > 0)::text AS total_tersedia
          FROM alat
        `),
        query<{ total_selesai: string }>(
          "SELECT COUNT(*)::text AS total_selesai FROM peminjaman WHERE status = 'Dikembalikan'"
        ),
        query<{ id_kategori: string; nama_kategori: string; alat_count: string }>(`
          SELECT k.id_kategori, k.nama_kategori, COUNT(a.id_alat)::text AS alat_count
          FROM kategori k
          LEFT JOIN alat a ON a.id_kategori = k.id_kategori
          GROUP BY k.id_kategori, k.nama_kategori
          ORDER BY k.nama_kategori ASC
        `),
        query<{
          id_alat: string;
          kode_alat: string;
          nama_alat: string;
          stok_total: number;
          stok_tersedia: number;
          denda_per_hari: string;
          kondisi: string;
          nama_kategori: string | null;
        }>(`
          SELECT a.id_alat, a.kode_alat, a.nama_alat, a.stok_total, a.stok_tersedia, a.denda_per_hari, a.kondisi, k.nama_kategori
          FROM alat a
          LEFT JOIN kategori k ON k.id_kategori = a.id_kategori
          ORDER BY a.id_alat ASC
        `),
      ]);

      dbReady = true;
      totalAlat = Number(statsRes.rows[0]?.total_alat ?? 0);
      unitAktif = Number(statsRes.rows[0]?.unit_aktif ?? 0);
      totalTersedia = Number(statsRes.rows[0]?.total_tersedia ?? 0);
      totalSelesai = Number(selesaiRes.rows[0]?.total_selesai ?? 0);
      kategoriList = katRes.rows.map((r) => ({
        id_kategori: Number(r.id_kategori),
        nama_kategori: r.nama_kategori,
        alat_count: Number(r.alat_count),
      }));
      totalKategori = kategoriList.length;

      alatList = alatRes.rows.map((r) => {
        const kat = r.nama_kategori ?? "Umum";
        return {
          id_alat: Number(r.id_alat),
          kode_alat: r.kode_alat,
          nama_alat: r.nama_alat,
          stok_total: Number(r.stok_total),
          stok_tersedia: Number(r.stok_tersedia),
          denda_per_hari: Number(r.denda_per_hari),
          kondisi: r.kondisi,
          nama_kategori: kat,
          ruangan: resolveRuangan(kat, r.nama_alat),
          image_url: resolveImageUrl(r.nama_alat, kat),
        };
      });
    } catch {
      dbReady = false;
    }
  }

  return (
    <LandingClient
      user={user}
      dbReady={dbReady}
      stats={{
        totalAlat,
        unitAktif,
        totalKategori,
        totalSelesai,
        totalTersedia,
      }}
      alatList={alatList}
      kategoriList={kategoriList}
    />
  );
}
