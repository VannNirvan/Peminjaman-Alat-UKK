@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Riwayat Peminjaman Alat</h4>
        <p class="text-secondary small mb-0">Daftar seluruh pengajuan dan riwayat peminjaman sarana prasarana sekolah Anda.</p>
    </div>
    <div>
        <a href="{{ route('peminjam.pinjam.create') }}" class="btn-primary-action">
            <i data-lucide="plus-circle" style="width: 16px; height: 16px;"></i>
            <span>Ajukan Peminjaman Baru</span>
        </a>
    </div>
</div>

<!-- Table Card -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Alat Sekolah</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Status</th>
                    <th>Informasi / Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPinjam as $item)
                    @php
                        $statusClass = match($item->status) {
                            'Disetujui' => 'badge-status-disetujui',
                            'Pending' => 'badge-status-pending',
                            'Ditolak' => 'badge-status-ditolak',
                            default => 'badge-status-dikembalikan',
                        };
                        $dotColor = match($item->status) {
                            'Disetujui' => '#10B981',
                            'Pending' => '#F59E0B',
                            'Ditolak' => '#EF4444',
                            default => '#64748B',
                        };
                    @endphp
                    <tr>
                        <td class="font-mono text-muted fw-semibold">#{{ $item->id_peminjaman }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $item->alat ? $item->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                     alt="{{ $item->alat->nama_alat ?? 'Alat' }}"
                                     class="item-thumb">
                                <div>
                                    <div class="fw-bold text-dark">{{ $item->alat->nama_alat ?? 'Alat Dihapus' }}</div>
                                    <div class="font-mono text-muted" style="font-size: 0.74rem;">{{ $item->alat->kode_alat ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-pill-soft">{{ $item->jumlah_pinjam }} Unit</span>
                        </td>
                        <td>
                            <span class="small text-secondary">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('d M Y') }}</span>
                        </td>
                        <td>
                            <span class="small fw-semibold text-dark">{{ \Carbon\Carbon::parse($item->tgl_rencana_kembali)->translatedFormat('d M Y') }}</span>
                        </td>
                        <td>
                            <span class="badge-pill-soft {{ $statusClass }}">
                                <span class="status-dot" style="background-color: {{ $dotColor }};"></span>
                                {{ $item->status === 'Pending' ? 'Menunggu Persetujuan' : $item->status }}
                            </span>
                        </td>
                        <td>
                            @if ($item->status === 'Pending')
                                <span class="text-warning small d-inline-flex align-items-center gap-1 fw-medium">
                                    <i data-lucide="clock" style="width: 14px; height: 14px;"></i>
                                    Menunggu persetujuan petugas
                                </span>
                            @elseif ($item->status === 'Disetujui')
                                <span class="text-success small d-inline-flex align-items-center gap-1 fw-medium">
                                    <i data-lucide="check-circle-2" style="width: 14px; height: 14px;"></i>
                                    Disetujui oleh {{ $item->petugas->nama_lengkap ?? 'Petugas' }}
                                </span>
                            @elseif ($item->status === 'Dikembalikan')
                                <span class="text-secondary small d-inline-flex align-items-center gap-1">
                                    <i data-lucide="package-check" style="width: 14px; height: 14px;"></i>
                                    Selesai dikembalikan
                                </span>
                                @if ($item->pengembalian && $item->pengembalian->total_denda > 0)
                                    <div class="text-danger small fw-bold font-mono mt-0.5">
                                        Denda: Rp {{ number_format($item->pengembalian->total_denda, 0, ',', '.') }}
                                    </div>
                                @endif
                            @elseif ($item->status === 'Ditolak')
                                <span class="text-danger small d-inline-flex align-items-center gap-1 fw-medium">
                                    <i data-lucide="x-circle" style="width: 14px; height: 14px;"></i>
                                    Pengajuan tidak disetujui
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted small">
                            <i data-lucide="inbox" class="text-secondary d-block mx-auto mb-2" style="width: 30px; height: 30px;"></i>
                            Belum ada riwayat pengajuan peminjaman alat. Silakan klik tombol "Ajukan Peminjaman Baru".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($riwayatPinjam->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $riwayatPinjam->links() }}
        </div>
    @endif
</div>
@endsection
