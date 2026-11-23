@extends('layouts.app')

@section('title', 'Dashboard Petugas Sarpras')

@section('content')
<!-- Operational Desk Header -->
<section class="dash-header" aria-label="Meja Kerja Petugas Sarpras">
    <div>
        <h2 class="dash-greeting">Selamat bertugas, {{ Auth::user()->nama_lengkap }}</h2>
        <p class="dash-subtitle">
            @if ($pendingCount > 0)
                Saat ini terdapat <strong>{{ $pendingCount }} permohonan baru</strong> yang menunggu keputusan persetujuan dan <strong>{{ $sedangDipinjamCount }} peminjaman aktif</strong> yang sedang berjalan.
            @else
                Seluruh pengajuan peminjaman telah diverifikasi. Anda dapat memantau pengembalian alat aktif atau mencetak laporan berkala.
            @endif
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('petugas.persetujuan.index') }}" class="btn-primary-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <rect x="5" y="4" width="14" height="17" rx="2.5" stroke="currentColor" stroke-width="2"/>
                <path d="M9 12.5L11.2 14.7L15.5 10.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Periksa Pengajuan ({{ $pendingCount }})</span>
        </a>
        <a href="{{ route('petugas.laporan.index') }}" class="btn-outline-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M7 8V4.5H17V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="4" y="8" width="16" height="8.5" rx="2" stroke="currentColor" stroke-width="2"/>
                <rect x="7.5" y="14" width="9" height="6" rx="1" fill="#FFFFFF" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span>Cetak Laporan</span>
        </a>
    </div>
</section>

@if ($terlambatCount > 0)
    <div class="dash-alert-strip is-danger" role="region" aria-label="Peringatan Peminjaman Jatuh Tempo">
        <div class="d-flex align-items-center gap-3">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="flex-shrink-0" aria-hidden="true">
                <path d="M12 3.8L21.2 19.5H2.8L12 3.8Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <path d="M12 9.8V13.8M12 16.8H12.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            <div>
                <div class="fw-bold" style="font-size: 0.94rem;">{{ $terlambatCount }} peminjaman aktif telah melewati tanggal jatuh tempo</div>
                <div style="font-size: 0.85rem; font-weight: 600;">Denda keterlambatan akan dihitung otomatis oleh sistem saat fisik barang diterima kembali.</div>
            </div>
        </div>
        <a href="{{ route('petugas.pengembalian.index', ['filter' => 'terlambat']) }}" class="btn-table-action" style="border-color: #FCA5A5; color: #991B1B;">
            <span>Periksa Barang Terlambat</span>
        </a>
    </div>
@endif

<!-- 4-Column Connected Circulation Ledger -->
<div class="metric-ledger cols-4 mb-4">
    <a href="{{ route('petugas.persetujuan.index') }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Menunggu Persetujuan</span>
            <span class="metric-icon-chip" style="background-color: #FFFBEB; color: #92400E;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="5" y="4" width="14" height="17" rx="2.5" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                    <path d="M9 10H15M9 14H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value" style="{{ $pendingCount > 0 ? 'color: #92400E;' : '' }}">{{ $pendingCount }}</div>
        <div class="metric-note">Permohonan baru perlu diverifikasi</div>
    </a>

    <a href="{{ route('petugas.pengembalian.index') }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Sedang Dipinjam</span>
            <span class="metric-icon-chip" style="background-color: #EFF6FF; color: #1D4ED8;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value text-primary">{{ $sedangDipinjamCount }}</div>
        <div class="metric-note">Transaksi aktif di tangan peminjam</div>
    </a>

    <a href="{{ route('petugas.pengembalian.index', ['filter' => 'terlambat']) }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Melewati Batas Waktu</span>
            <span class="metric-icon-chip" style="background-color: #FEF2F2; color: #991B1B;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 7.5V12.2L15 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value" style="{{ $terlambatCount > 0 ? 'color: #991B1B;' : '' }}">{{ $terlambatCount }}</div>
        <div class="metric-note">Wajib segera dikembalikan ke sarpras</div>
    </a>

    <a href="{{ route('petugas.laporan.index') }}" class="metric-cell">
        <div class="metric-cell-head">
            <span class="metric-label">Selesai Hari Ini</span>
            <span class="metric-icon-chip" style="background-color: #ECFDF5; color: #065F46;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                    <path d="M8.5 12.3L10.8 14.6L15.5 9.8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </div>
        <div class="metric-value" style="color: #065F46;">{{ $kembaliHariIniCount }}</div>
        <div class="metric-note">Pengembalian fisik diterima hari ini</div>
    </a>
</div>

<!-- Dual Circulation Action Tables -->
<div class="row g-4">
    <!-- Antrean Pengajuan Pending -->
    <div class="col-xl-6">
        <section class="workspace-panel h-100 d-flex flex-column overflow-hidden" aria-labelledby="headingAntreanPending">
            <div class="workspace-panel-head">
                <div>
                    <h3 class="workspace-panel-title" id="headingAntreanPending">Permohonan Menunggu Persetujuan</h3>
                    <p class="workspace-panel-sub">Setujui langsung atau buka halaman verifikasi untuk menolak</p>
                </div>
                <a href="{{ route('petugas.persetujuan.index') }}" class="panel-link-btn">Kelola Semua</a>
            </div>

            <div class="table-responsive flex-grow-1">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Alat & Jumlah</th>
                            <th>Peminjam</th>
                            <th>Rencana Pinjam</th>
                            <th class="text-end">Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antreanPending as $p)
                            @php
                                $uInit = collect(explode(' ', trim($p->user->nama_lengkap ?? 'U')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'U';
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
                                            <div class="table-secondary-text text-primary fw-bold">{{ $p->jumlah_pinjam }} unit diminta</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2.5">
                                        <div class="user-avatar-sm" aria-hidden="true">{{ $uInit }}</div>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $p->user->nama_lengkap ?? 'Pengguna' }}</div>
                                            <div class="table-secondary-text" style="margin-top: 0.08rem;">Akun: {{ $p->user->username ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark tabular-nums" style="font-size: 0.88rem;">
                                        {{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="table-secondary-text tabular-nums" style="margin-top: 0.08rem;">
                                        s.d. {{ \Carbon\Carbon::parse($p->tgl_rencana_kembali)->translatedFormat('d M Y') }}
                                    </div>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('petugas.persetujuan.setujui', $p->id_peminjaman) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn-approve-row" aria-label="Setujui peminjaman {{ $p->alat->nama_alat ?? 'alat' }} untuk {{ $p->user->nama_lengkap ?? 'peminjam' }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M5 12.5L9.5 17L19 7.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span>Setujui</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state-box">
                                        <div class="empty-state-icon" style="background-color: #ECFDF5; color: #065F46; border-color: #6EE7B7;" aria-hidden="true">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M5.5 12.5L10 17L18.5 8" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div class="empty-state-title">Antrean persetujuan bersih</div>
                                        <p class="empty-state-desc mb-0">Seluruh pengajuan peminjaman yang masuk telah selesai diverifikasi oleh petugas.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Barang Sedang Dipinjam & Jatuh Tempo -->
    <div class="col-xl-6">
        <section class="workspace-panel h-100 d-flex flex-column overflow-hidden" aria-labelledby="headingPinjamanAktif">
            <div class="workspace-panel-head">
                <div>
                    <h3 class="workspace-panel-title" id="headingPinjamanAktif">Alat Sedang Dipinjam</h3>
                    <p class="workspace-panel-sub">Diurutkan dari batas waktu pengembalian paling dekat</p>
                </div>
                <a href="{{ route('petugas.pengembalian.index') }}" class="panel-link-btn">Pantau Semua</a>
            </div>

            <div class="table-responsive flex-grow-1">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Alat & Jumlah</th>
                            <th>Peminjam</th>
                            <th>Batas Kembali</th>
                            <th class="text-end">Serah Terima</th>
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
                                            <div class="table-secondary-text">{{ $p->jumlah_pinjam }} unit dipinjam</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $p->user->nama_lengkap ?? 'Pengguna' }}</div>
                                    <div class="table-secondary-text" style="margin-top: 0.08rem;">Akun: {{ $p->user->username ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold tabular-nums" style="font-size: 0.88rem; {{ $isTerlambat ? 'color: #991B1B;' : '' }}">
                                        {{ $tglRencana->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="mt-1">
                                        @if ($isTerlambat)
                                            <span class="badge-pill-soft badge-status-ditolak" style="font-size: 0.74rem; padding: 0.2rem 0.55rem;">
                                                Terlambat {{ abs($selisihHari) }} Hari
                                            </span>
                                        @elseif ($selisihHari === 0)
                                            <span class="badge-pill-soft badge-status-pending" style="font-size: 0.74rem; padding: 0.2rem 0.55rem;">
                                                Batas Hari Ini
                                            </span>
                                        @else
                                            <span class="badge-pill-soft badge-status-disetujui" style="font-size: 0.74rem; padding: 0.2rem 0.55rem;">
                                                Sisa {{ $selisihHari }} Hari
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('petugas.pengembalian.proses', $p->id_peminjaman) }}" class="btn-table-action">
                                        <span>Terima Kembali</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state-box">
                                        <div class="empty-state-icon" aria-hidden="true">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                                <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </div>
                                        <div class="empty-state-title">Tidak ada pinjaman yang sedang berjalan</div>
                                        <p class="empty-state-desc mb-0">Seluruh peralatan sekolah saat ini berada di ruang penyimpanan sarpras.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
