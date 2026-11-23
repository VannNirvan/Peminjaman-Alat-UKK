@extends('layouts.app')

@section('title', 'Cetak Laporan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Laporan Peminjaman & Pengembalian Alat</h4>
        <p class="text-secondary small mb-0">Rekapitulasi sirkulasi peminjaman inventaris sekolah dan catatan denda keterlambatan.</p>
    </div>
    <div>
        <a href="{{ route('petugas.laporan.cetak', request()->query()) }}" target="_blank" class="btn-primary-action">
            <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
            <span>Cetak Laporan / Simpan PDF</span>
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card-custom mb-4 p-3">
    <form action="{{ route('petugas.laporan.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary mb-1">Dari Tanggal Pinjam</label>
            <input type="date" name="tgl_mulai" class="form-control" value="{{ request('tgl_mulai') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary mb-1">Sampai Tanggal</label>
            <input type="date" name="tgl_selesai" class="form-control" value="{{ request('tgl_selesai') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary mb-1">Status Transaksi</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                <option value="Disetujui" {{ request('status') === 'Disetujui' ? 'selected' : '' }}>Disetujui (Sedang Dipinjam)</option>
                <option value="Dikembalikan" {{ request('status') === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan (Selesai)</option>
                <option value="Ditolak" {{ request('status') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Terapkan</button>
            <a href="{{ route('petugas.laporan.index') }}" class="btn-outline-action">Reset</a>
        </div>
    </form>
</div>

<!-- Stat Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="stat-label">Total Transaksi</span>
                    <div class="stat-value">{{ $totalData }}</div>
                </div>
                <div class="stat-icon-wrapper" style="background-color: #EFF6FF; color: #2563EB;">
                    <i data-lucide="file-spreadsheet" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <div class="stat-desc">Sesuai periode & filter terpilih</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="stat-label">Total Unit Dipinjam</span>
                    <div class="stat-value text-primary">{{ $totalAlatDipinjam }} Unit</div>
                </div>
                <div class="stat-icon-wrapper" style="background-color: #ECFDF5; color: #059669;">
                    <i data-lucide="package-check" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <div class="stat-desc">Akumulasi unit barang keluar</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="stat-label">Total Kas Denda</span>
                    <div class="stat-value font-mono text-danger" style="font-size: 1.5rem;">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon-wrapper" style="background-color: #FEF2F2; color: #DC2626;">
                    <i data-lucide="wallet" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <div class="stat-desc">Dari transaksi pengembalian selesai</div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Alat Sekolah</th>
                    <th>Peminjam</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tgl Dikembalikan</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan as $row)
                    @php
                        $statusClass = match($row->status) {
                            'Disetujui' => 'badge-status-disetujui',
                            'Pending' => 'badge-status-pending',
                            'Ditolak' => 'badge-status-ditolak',
                            default => 'badge-status-dikembalikan',
                        };
                        $dotColor = match($row->status) {
                            'Disetujui' => '#10B981',
                            'Pending' => '#F59E0B',
                            'Ditolak' => '#EF4444',
                            default => '#64748B',
                        };
                    @endphp
                    <tr>
                        <td class="font-mono text-muted fw-semibold">#{{ $row->id_peminjaman }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <img src="{{ $row->alat ? $row->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                     alt="{{ $row->alat->nama_alat ?? 'Alat' }}"
                                     class="item-thumb me-2">
                                <div>
                                    <div class="fw-bold text-dark">{{ $row->alat->nama_alat ?? '-' }}</div>
                                    <div class="font-mono text-muted" style="font-size: 0.72rem;">{{ $row->alat->kode_alat ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark small">{{ $row->user->nama_lengkap ?? 'User' }}</div>
                            <small class="text-muted">&#64;{{ $row->user->username ?? '-' }}</small>
                        </td>
                        <td><span class="badge-pill-soft">{{ $row->jumlah_pinjam }} Unit</span></td>
                        <td><span class="small text-secondary">{{ \Carbon\Carbon::parse($row->tgl_pinjam)->translatedFormat('d M Y') }}</span></td>
                        <td><span class="small text-secondary">{{ \Carbon\Carbon::parse($row->tgl_rencana_kembali)->translatedFormat('d M Y') }}</span></td>
                        <td>
                            @if ($row->pengembalian)
                                <span class="small fw-semibold text-dark">{{ \Carbon\Carbon::parse($row->pengembalian->tgl_kembali_aktual)->translatedFormat('d M Y') }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-pill-soft {{ $statusClass }}">
                                <span class="status-dot" style="background-color: {{ $dotColor }};"></span>
                                {{ $row->status === 'Pending' ? 'Menunggu' : $row->status }}
                            </span>
                        </td>
                        <td>
                            @if ($row->pengembalian && $row->pengembalian->total_denda > 0)
                                <span class="fw-bold text-danger font-mono small">Rp {{ number_format($row->pengembalian->total_denda, 0, ',', '.') }}</span>
                            @elseif ($row->pengembalian)
                                <span class="text-success small fw-semibold">Rp 0</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted small">
                            <i data-lucide="file-text" class="text-secondary d-block mx-auto mb-2" style="width: 30px; height: 30px;"></i>
                            Tidak ada data transaksi yang sesuai dengan filter periode.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($laporan->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $laporan->links() }}
        </div>
    @endif
</div>
@endsection
