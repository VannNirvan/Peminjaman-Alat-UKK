<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sirkulasi - Peminjaman Alat SMK Telekomunikasi DU</title>

    <!-- Disable / Remove Favicon Logo Title -->
    <link rel="icon" href="data:,">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #fff;
            padding: 24px;
        }

        .screen-toolbar {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #F8FAFC;
        }

        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 24px;
            text-align: center;
        }

        .kop-surat h4 {
            margin: 0;
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-surat h3 {
            margin: 2px 0;
            font-size: 17pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-surat p {
            margin: 0;
            font-size: 9.5pt;
        }

        .judul-laporan {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul-laporan h5 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .table-laporan {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }

        .table-laporan th, .table-laporan td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .table-laporan th {
            background-color: #f2f2f2 !important;
            text-align: center;
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .ttd-container {
            margin-top: 40px;
            width: 100%;
            page-break-inside: avoid;
        }

        .ttd-box {
            width: 280px;
            text-align: center;
            font-size: 10.5pt;
        }

        .ttd-space {
            height: 70px;
        }

        /* Non-printable action bar */
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi di Layar (Disembunyikan saat dicetak) -->
    <div class="no-print screen-toolbar mb-4 p-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 bg-primary text-white rounded-2 d-flex align-items-center justify-content-center">
                <i data-lucide="printer" class="w-5 h-5"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0 text-dark">Pratinjau Cetak Laporan</h6>
                <small class="text-muted">Gunakan opsi cetak peramban atau simpan langsung sebagai dokumen PDF resmi.</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm px-3 fw-semibold">
                <i data-lucide="printer" class="w-4 h-4 me-1 inline"></i> Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm px-3">
                <i data-lucide="x" class="w-4 h-4 me-1 inline"></i> Tutup Tab
            </button>
        </div>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat">
        <h4>YAYASAN PONDOK PESANTREN DARUL 'ULUM</h4>
        <h3>SMK TELEKOMUNIKASI DARUL 'ULUM (DU)</h3>
        <h4>UNIT SARANA DAN PRASARANA PEMINJAMAN ALAT</h4>
        <p>Kompleks PP Darul 'Ulum Peterongan, Jombang, Jawa Timur</p>
    </div>

    <!-- Judul Dokumen -->
    <div class="judul-laporan">
        <h5>LAPORAN SIRKULASI PEMINJAMAN & PENGEMBALIAN ALAT</h5>
        <div style="font-size: 9.5pt;">
            Periode: 
            <strong>
                {{ request('tgl_mulai') ? \Carbon\Carbon::parse(request('tgl_mulai'))->translatedFormat('d F Y') : 'Awal Sistem' }} 
                s/d 
                {{ request('tgl_selesai') ? \Carbon\Carbon::parse(request('tgl_selesai'))->translatedFormat('d F Y') : 'Hari Ini' }}
            </strong>
            @if (request('status'))
                &bull; Status: <strong>{{ request('status') }}</strong>
            @endif
        </div>
    </div>

    <!-- Tabel Data Laporan -->
    <table class="table-laporan mb-3">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 50px;">ID</th>
                <th>Nama Peminjam</th>
                <th>Alat Inventaris</th>
                <th style="width: 45px;">Qty</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Tgl Aktual Kembali</th>
                <th>Status</th>
                <th>Denda Keterlambatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">#{{ $row->id_peminjaman }}</td>
                    <td>
                        <strong>{{ $row->user->nama_lengkap ?? 'User Dihapus' }}</strong><br>
                        <small style="color: #444;">Username: {{ $row->user->username ?? '-' }}</small>
                    </td>
                    <td>
                        {{ $row->alat->nama_alat ?? 'Alat Dihapus' }}<br>
                        <small style="color: #444;">Kode: {{ $row->alat->kode_alat ?? '-' }}</small>
                    </td>
                    <td class="text-center">{{ $row->jumlah_pinjam }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($row->tgl_pinjam)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($row->tgl_rencana_kembali)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ $row->pengembalian ? \Carbon\Carbon::parse($row->pengembalian->tgl_kembali_aktual)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-center font-monospace">{{ $row->status }}</td>
                    <td class="text-end">
                        @if ($row->pengembalian && $row->pengembalian->total_denda > 0)
                            Rp {{ number_format($row->pengembalian->total_denda, 0, ',', '.') }}
                        @else
                            Rp 0
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-3">Tidak ada data transaksi yang tercatat dalam periode laporan ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f9f9f9;">
                <td colspan="4" class="text-center">TOTAL KESELURUHAN</td>
                <td class="text-center">{{ $transaksi->sum('jumlah_pinjam') }} Unit</td>
                <td colspan="4" class="text-end">TOTAL DENDA TERKUMPUL:</td>
                <td class="text-end">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <!-- Tanda Tangan Resmi -->
    <div class="ttd-container d-flex justify-content-between">
        <div class="ttd-box">
            <p class="mb-1">Mengetahui,</p>
            <p class="mb-0"><strong>Kepala Laboratorium & Sarpras</strong></p>
            <div class="ttd-space"></div>
            <p class="mb-0 text-decoration-underline"><strong>Drs. H. Mulyadi, M.Kom.</strong></p>
            <p class="mb-0 text-muted" style="font-size: 8.5pt;">NIP. 19780512 200212 1 003</p>
        </div>

        <div class="ttd-box">
            <p class="mb-1">{{ date('d F Y') }}</p>
            <p class="mb-0"><strong>Petugas Pengelola Sarpras</strong></p>
            <div class="ttd-space"></div>
            <p class="mb-0 text-decoration-underline"><strong>{{ Auth::user()->nama_lengkap ?? 'Petugas Sarpras' }}</strong></p>
            <p class="mb-0 text-muted" style="font-size: 8.5pt;">Petugas Verifikator UKK</p>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
