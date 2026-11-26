import { PrintToolbar } from "@/components/PrintToolbar";
import { requireRole } from "@/lib/auth";
import { query } from "@/lib/db";
import { formatDateId, formatDateSlash, formatRupiah } from "@/lib/helpers";

export const dynamic = "force-dynamic";

export default async function PetugasLaporanCetakPage({
  searchParams,
}: {
  searchParams: Promise<{ tgl_mulai?: string; tgl_selesai?: string; status?: string }>;
}) {
  const user = await requireRole("petugas");
  const params = await searchParams;

  const tglMulai = (params.tgl_mulai ?? "").trim();
  const tglSelesai = (params.tgl_selesai ?? "").trim();
  const status = (params.status ?? "").trim();

  const conds: string[] = [];
  const vals: unknown[] = [];

  if (tglMulai) {
    vals.push(tglMulai);
    conds.push(`p.tgl_pinjam >= $${vals.length}::date`);
  }
  if (tglSelesai) {
    vals.push(tglSelesai);
    conds.push(`p.tgl_pinjam <= $${vals.length}::date`);
  }
  if (status) {
    vals.push(status);
    conds.push(`p.status = $${vals.length}`);
  }
  const whereSql = conds.length ? `WHERE ${conds.join(" AND ")}` : "";

  const res = await query<{
    id_peminjaman: string;
    jumlah_pinjam: number;
    tgl_pinjam: string;
    tgl_rencana_kembali: string;
    status: string;
    nama_lengkap: string | null;
    username: string | null;
    nama_alat: string | null;
    kode_alat: string | null;
    tgl_kembali_aktual: string | null;
    total_denda: string | null;
  }>(
    `SELECT p.id_peminjaman, p.jumlah_pinjam, p.tgl_pinjam, p.tgl_rencana_kembali, p.status,
            u.nama_lengkap, u.username, a.nama_alat, a.kode_alat,
            pg.tgl_kembali_aktual, pg.total_denda
     FROM peminjaman p
     LEFT JOIN users u ON u.id_user = p.id_user
     LEFT JOIN alat a ON a.id_alat = p.id_alat
     LEFT JOIN pengembalian pg ON pg.id_peminjaman = p.id_peminjaman
     ${whereSql}
     ORDER BY p.tgl_pinjam DESC`,
    vals
  );

  const transaksi = res.rows;
  const totalUnit = transaksi.reduce((sum, r) => sum + Number(r.jumlah_pinjam), 0);
  const totalDenda = transaksi.reduce((sum, r) => sum + Number(r.total_denda ?? 0), 0);

  return (
    <div style={{ padding: "24px", backgroundColor: "#FFFFFF", color: "#000000", fontFamily: "'Times New Roman', Times, serif" }}>
      <style>{`
        .kop-surat { border-bottom: 3px double #000; padding-bottom: 12px; margin-bottom: 22px; text-align: center; }
        .kop-surat h4 { margin: 0; font-size: 14pt; font-weight: bold; text-transform: uppercase; font-family: 'Times New Roman', Times, serif; color: #000; }
        .kop-surat h3 { margin: 2px 0; font-size: 16pt; font-weight: bold; text-transform: uppercase; font-family: 'Times New Roman', Times, serif; color: #000; }
        .table-laporan { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        .table-laporan th, .table-laporan td { border: 1px solid #000; padding: 6px 8px; vertical-align: middle; }
        .table-laporan th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        @media print { .no-print { display: none !important; } }
      `}</style>

      <PrintToolbar />

      <div className="kop-surat">
        <h4>YAYASAN PONDOK PESANTREN DARUL &apos;ULUM</h4>
        <h3>SMK TELEKOMUNIKASI DARUL &apos;ULUM (DU)</h3>
        <h4>UNIT SARANA DAN PRASARANA PEMINJAMAN ALAT</h4>
        <p style={{ margin: "3px 0 0", fontSize: "9.5pt" }}>Kompleks PP Darul &apos;Ulum Peterongan, Jombang, Jawa Timur</p>
      </div>

      <div style={{ textAlign: "center", marginBottom: "18px" }}>
        <h5 style={{ fontSize: "13pt", fontWeight: "bold", textDecoration: "underline", margin: "0 0 4px", textTransform: "uppercase" }}>
          LAPORAN SIRKULASI PEMINJAMAN &amp; PENGEMBALIAN ALAT
        </h5>
        <div style={{ fontSize: "9.5pt" }}>
          Periode:{" "}
          <strong>
            {tglMulai ? formatDateId(tglMulai, true) : "Awal Sistem"} s/d{" "}
            {tglSelesai ? formatDateId(tglSelesai, true) : "Hari Ini"}
          </strong>
          {status && (
            <>
              {" "}&bull; Status: <strong>{status}</strong>
            </>
          )}
        </div>
      </div>

      <table className="table-laporan">
        <thead>
          <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama Peminjam</th>
            <th>Alat Inventaris</th>
            <th>Qty</th>
            <th>Tgl Pinjam</th>
            <th>Rencana Kembali</th>
            <th>Tgl Aktual</th>
            <th>Status</th>
            <th>Denda</th>
          </tr>
        </thead>
        <tbody>
          {transaksi.length === 0 ? (
            <tr>
              <td colSpan={10} style={{ textAlign: "center", padding: "14px" }}>
                Tidak ada data transaksi yang tercatat dalam periode laporan ini.
              </td>
            </tr>
          ) : (
            transaksi.map((row, idx) => (
              <tr key={row.id_peminjaman}>
                <td style={{ textAlign: "center" }}>{idx + 1}</td>
                <td style={{ textAlign: "center" }}>#{row.id_peminjaman}</td>
                <td>
                  <strong>{row.nama_lengkap ?? "User Dihapus"}</strong>
                  <br />
                  <small style={{ color: "#444" }}>Username: {row.username ?? "-"}</small>
                </td>
                <td>
                  {row.nama_alat ?? "Alat Dihapus"}
                  <br />
                  <small style={{ color: "#444" }}>Kode: {row.kode_alat ?? "-"}</small>
                </td>
                <td style={{ textAlign: "center" }}>{row.jumlah_pinjam}</td>
                <td style={{ textAlign: "center" }}>{formatDateSlash(row.tgl_pinjam)}</td>
                <td style={{ textAlign: "center" }}>{formatDateSlash(row.tgl_rencana_kembali)}</td>
                <td style={{ textAlign: "center" }}>{row.tgl_kembali_aktual ? formatDateSlash(row.tgl_kembali_aktual) : "-"}</td>
                <td style={{ textAlign: "center" }}>{row.status}</td>
                <td style={{ textAlign: "right" }}>{formatRupiah(row.total_denda ?? 0)}</td>
              </tr>
            ))
          )}
        </tbody>
        <tfoot>
          <tr style={{ fontWeight: "bold", backgroundColor: "#f9f9f9" }}>
            <td colSpan={4} style={{ textAlign: "center" }}>TOTAL KESELURUHAN</td>
            <td style={{ textAlign: "center" }}>{totalUnit} Unit</td>
            <td colSpan={4} style={{ textAlign: "right" }}>TOTAL DENDA TERKUMPUL:</td>
            <td style={{ textAlign: "right" }}>{formatRupiah(totalDenda)}</td>
          </tr>
        </tfoot>
      </table>

      <div style={{ display: "flex", justifyContent: "space-between", marginTop: "40px", pageBreakInside: "avoid" }}>
        <div style={{ width: 260, textAlign: "center", fontSize: "10.5pt" }}>
          <p>Mengetahui,</p>
          <p><strong>Kepala Laboratorium &amp; Sarpras</strong></p>
          <div style={{ height: 68 }} />
          <p style={{ textDecoration: "underline", fontWeight: "bold" }}>Drs. H. Mulyadi, M.Kom.</p>
          <p style={{ fontSize: "8.5pt", color: "#444" }}>NIP. 19780512 200212 1 003</p>
        </div>

        <div style={{ width: 260, textAlign: "center", fontSize: "10.5pt" }}>
          <p>{formatDateId(new Date(), true)}</p>
          <p><strong>Petugas Pengelola Sarpras</strong></p>
          <div style={{ height: 68 }} />
          <p style={{ textDecoration: "underline", fontWeight: "bold" }}>{user.nama_lengkap}</p>
          <p style={{ fontSize: "8.5pt", color: "#444" }}>Petugas Verifikator UKK</p>
        </div>
      </div>
    </div>
  );
}
