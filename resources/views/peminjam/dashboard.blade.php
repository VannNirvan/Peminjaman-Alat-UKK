@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')
<!-- Borrower Portal Header -->
<section class="dash-header" aria-label="Ringkasan Akun Peminjam">
    <div>
        <h2 class="dash-greeting">Halo, {{ Auth::user()->nama_lengkap }}</h2>
        <p class="dash-subtitle">
            Pilih peralatan praktik atau pembelajaran dari katalog sekolah, pantau status verifikasi petugas, dan perhatikan batas tanggal pengembalian agar bebas dari denda keterlambatan.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('peminjam.alat.index') }}" class="btn-outline-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/>
                <path d="M16 16L20.5 20.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            <span>Lihat Katalog Alat</span>
        </a>
        <a href="{{ route('peminjam.pinjam.create') }}" class="btn-primary-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
            </svg>
            <span>Ajukan Peminjaman</span>
        </a>
    </div>
</section>

<!-- 4-Column Personal Circulation Ledger -->
<div class="metric-ledger cols-4 mb-4">
    <a href="{{ route('peminjam.kembali.index') }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Sedang Dipinjam</span>
            <span class="metric-icon-chip" style="background-color: #EFF6FF; color: #1D4ED8;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value text-primary">{{ $pinjamanAktifCount }}</div>
        <div class="metric-note">Alat yang sedang Anda gunakan</div>
    </a>

    <a href="{{ route('peminjam.pinjam.index') }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Menunggu Persetujuan</span>
            <span class="metric-icon-chip" style="background-color: #FFFBEB; color: #92400E;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 7.5V12.2L15 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value" style="{{ $pendingCount > 0 ? 'color: #92400E;' : '' }}">{{ $pendingCount }}</div>
        <div class="metric-note">Sedang ditinjau petugas sarpras</div>
    </a>

    <a href="{{ route('peminjam.pinjam.index') }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Selesai Dikembalikan</span>
            <span class="metric-icon-chip" style="background-color: #ECFDF5; color: #065F46;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                    <path d="M8.5 12.3L10.8 14.6L15.5 9.8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value" style="color: #065F46;">{{ $selesaiCount }}</div>
        <div class="metric-note">Total riwayat pinjaman tuntas</div>
    </a>

    <a href="{{ route('peminjam.pinjam.index') }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Catatan Denda Saya</span>
            <span class="metric-icon-chip" style="background-color: #FEF2F2; color: #991B1B;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="4" y="4" width="16" height="16" rx="2.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                    <path d="M8 9.5H16M8 13.5H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value is-currency" style="{{ $totalDendaSaya > 0 ? 'color: #991B1B;' : '' }}">
            Rp {{ number_format($totalDendaSaya, 0, ',', '.') }}
        </div>
        <div class="metric-note">Akumulasi denda keterlambatan</div>
    </a>
</div>

<!-- Active Loans & Recent History -->
<div class="row g-4">
    <!-- Pinjaman Aktif yang Sedang Berjalan -->
    <div class="col-lg-7">
        <section class="workspace-panel h-100 d-flex flex-column overflow-hidden" aria-labelledby="headingPinjamanSaya">
            <div class="workspace-panel-head">
                <div>
                    <h3 class="workspace-panel-title" id="headingPinjamanSaya">Alat yang Sedang Anda Pinjam</h3>
                    <p class="workspace-panel-sub">Pastikan pengembalian dilakukan sebelum melewati batas tanggal</p>
                </div>
                <a href="{{ route('peminjam.kembali.index') }}" class="panel-link-btn">Halaman Pengembalian</a>
            </div>

            <div class="table-responsive flex-grow-1">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Alat Sekolah</th>
                            <th>Jumlah</th>
                            <th>Batas Pengembalian</th>
                            <th class="text-end">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pinjamanAktif as $p)
                            @php
                                $tglRencana = \Carbon\Carbon::parse($p->tgl_rencana_kembali)->startOfDay();
                                $hariIni = now()->startOfDay();
                                $isTerlambat = $hariIni->gt($tglRencana);
                                $selisihHari = (int) $hariIni->diffInDays($tglRencana, false);
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $p->alat ? $p->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                             alt="{{ $p->alat->nama_alat ?? 'Alat Sekolah' }}"
                                             width="50"
                                             height="50"
                                             class="item-thumb">
                                        <div>
                                            <div class="table-primary-text">{{ $p->alat->nama_alat ?? '-' }}</div>
                                            <div class="table-secondary-text">{{ $p->alat->kategori->nama_kategori ?? 'Umum' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-pill-soft">{{ $p->jumlah_pinjam }} Unit</span>
                                </td>
                                <td>
                                    <div class="fw-bold tabular-nums" style="font-size: 0.9rem; {{ $isTerlambat ? 'color: #991B1B;' : '' }}">
                                        {{ $tglRencana->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="mt-1">
                                        @if ($isTerlambat)
                                            <span class="badge-pill-soft badge-status-ditolak" style="font-size: 0.74rem; padding: 0.2rem 0.55rem;">
                                                Terlambat {{ abs($selisihHari) }} Hari
                                            </span>
                                        @elseif ($selisihHari === 0)
                                            <span class="badge-pill-soft badge-status-pending" style="font-size: 0.74rem; padding: 0.2rem 0.55rem;">
                                                Jatuh Tempo Hari Ini
                                            </span>
                                        @else
                                            <span class="badge-pill-soft badge-status-disetujui" style="font-size: 0.74rem; padding: 0.2rem 0.55rem;">
                                                Sisa {{ $selisihHari }} Hari
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('peminjam.kembali.index') }}" class="btn-table-action">
                                        <span>Kembalikan</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state-box">
                                        <div class="empty-state-icon" style="background-color: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE;" aria-hidden="true">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                                <path d="M8.8 12.2L11 14.4L15.4 9.8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div class="empty-state-title">Tidak ada pinjaman aktif saat ini</div>
                                        <p class="empty-state-desc">Anda tidak sedang meminjam alat sekolah. Silakan buka katalog untuk melihat ketersediaan unit.</p>
                                        <a href="{{ route('peminjam.alat.index') }}" class="btn-primary-action">Jelajahi Katalog Alat</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Riwayat Transaksi Terakhir -->
    <div class="col-lg-5">
        <section class="workspace-panel h-100 d-flex flex-column overflow-hidden" aria-labelledby="headingRiwayatSaya">
            <div class="workspace-panel-head">
                <div>
                    <h3 class="workspace-panel-title" id="headingRiwayatSaya">Riwayat Pengajuan Terakhir</h3>
                    <p class="workspace-panel-sub">5 permohonan peminjaman terbaru milik akun Anda</p>
                </div>
                <a href="{{ route('peminjam.pinjam.index') }}" class="panel-link-btn">Semua Riwayat</a>
            </div>

            <div class="flex-grow-1">
                @if ($riwayatTerakhir->isEmpty())
                    <div class="empty-state-box">
                        <div class="empty-state-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="2"/>
                                <path d="M12 8V12L14.5 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="empty-state-title">Belum ada riwayat peminjaman</div>
                        <p class="empty-state-desc">Pengajuan peminjaman yang pernah Anda kirimkan akan tampil lengkap bersama statusnya di sini.</p>
                        <a href="{{ route('peminjam.pinjam.create') }}" class="btn-outline-action">Ajukan Peminjaman Pertama</a>
                    </div>
                @else
                    <ul class="activity-feed">
                        @foreach ($riwayatTerakhir as $r)
                            @php
                                $statusClass = match($r->status) {
                                    'Disetujui' => 'badge-status-disetujui',
                                    'Pending' => 'badge-status-pending',
                                    'Ditolak' => 'badge-status-ditolak',
                                    default => 'badge-status-dikembalikan',
                                };
                                $statusText = $r->status === 'Pending' ? 'Menunggu' : $r->status;
                            @endphp
                            <li class="activity-row align-items-center">
                                <img src="{{ $r->alat ? $r->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                     alt="{{ $r->alat->nama_alat ?? 'Alat Sekolah' }}"
                                     width="50"
                                     height="50"
                                     class="item-thumb">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <span class="table-primary-text text-truncate">{{ $r->alat->nama_alat ?? '-' }}</span>
                                        <span class="badge-pill-soft {{ $statusClass }}" style="font-size: 0.74rem; padding: 0.22rem 0.6rem;">
                                            {{ $statusText }}
                                        </span>
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 table-secondary-text" style="margin-top: 0;">
                                        <span class="tabular-nums">{{ $r->jumlah_pinjam }} unit, pinjam {{ \Carbon\Carbon::parse($r->tgl_pinjam)->translatedFormat('d M Y') }}</span>
                                        @if ($r->pengembalian && $r->pengembalian->total_denda > 0)
                                            <span class="font-mono fw-bold" style="color: #991B1B; font-size: 0.8rem;">
                                                Denda: Rp {{ number_format($r->pengembalian->total_denda, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
