@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
@php
    $rasioStok = $stokTotalUnit > 0 ? (int) round(($stokTersediaUnit / $stokTotalUnit) * 100) : 0;
    $unitDipinjam = max(0, $stokTotalUnit - $stokTersediaUnit);
@endphp

<!-- Executive Header -->
<section class="dash-header" aria-label="Ringkasan Eksekutif">
    <div>
        <h2 class="dash-greeting">Halo, {{ Auth::user()->nama_lengkap }}</h2>
        <p class="dash-subtitle">
            Pantau ketersediaan unit inventaris sekolah, sirkulasi peminjaman aktif, dan rekaman audit sistem dalam satu tampilan yang ringkas.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.alat.create') }}" class="btn-primary-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
            </svg>
            <span>Tambah Alat Baru</span>
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn-outline-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="9.5" cy="8.5" r="3.5" stroke="currentColor" stroke-width="2"/>
                <path d="M3.5 19.5C3.5 16.5 6.2 14.2 9.5 14.2C12.8 14.2 15.5 16.5 15.5 19.5M18 8V14M15 11H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>Tambah Pengguna</span>
        </a>
    </div>
</section>

<!-- Actionable Priority Strip (Rendered only when real attention items exist) -->
@if ($peminjamanTerlambat > 0)
    <div class="dash-alert-strip is-danger" role="region" aria-label="Peringatan Keterlambatan">
        <div class="d-flex align-items-center gap-3">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="flex-shrink-0" aria-hidden="true">
                <path d="M12 3.8L21.2 19.5H2.8L12 3.8Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <path d="M12 9.8V13.8M12 16.8H12.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            <div>
                <div class="fw-bold" style="font-size: 0.94rem;">Terdapat {{ $peminjamanTerlambat }} transaksi peminjaman yang melewati batas pengembalian</div>
                <div style="font-size: 0.85rem; font-weight: 600;">Segera koordinasikan tindak lanjut pengembalian bersama petugas sarpras.</div>
            </div>
        </div>
        <a href="{{ route('admin.peminjaman.index', ['status' => 'Terlambat']) }}" class="btn-table-action" style="border-color: #FCA5A5; color: #991B1B;">
            <span>Periksa Barang Terlambat</span>
        </a>
    </div>
@elseif ($peminjamanPending > 0)
    <div class="dash-alert-strip" role="region" aria-label="Informasi Antrean Persetujuan">
        <div class="d-flex align-items-center gap-3">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="flex-shrink-0" aria-hidden="true">
                <circle cx="12" cy="12" r="9" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                <path d="M12 7.5V12.2L15.2 14.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div>
                <div class="fw-bold" style="font-size: 0.94rem;">{{ $peminjamanPending }} permohonan peminjaman menunggu verifikasi</div>
                <div style="font-size: 0.85rem; font-weight: 600;">Pengajuan baru dari siswa atau guru siap ditinjau pada daftar transaksi.</div>
            </div>
        </div>
        <a href="{{ route('admin.peminjaman.index', ['status' => 'Pending']) }}" class="btn-table-action" style="border-color: #FCD34D; color: #92400E;">
            <span>Tinjau Permohonan</span>
        </a>
    </div>
@endif

<!-- Asymmetric Inventory Spotlight + Circulation Ledger -->
<div class="row g-4 mb-4">
    <div class="col-xl-5">
        <div class="inventory-spotlight">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <h3 class="spotlight-title">Ketersediaan Unit Inventaris</h3>
                    <div class="spotlight-figure mt-2">
                        {{ $stokTersediaUnit }} <span>dari {{ $stokTotalUnit }} unit siap pakai</span>
                    </div>
                </div>
                <a href="{{ route('admin.alat.index') }}" class="panel-link-btn">Kelola Alat</a>
            </div>

            <div>
                <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 0.84rem; font-weight: 700;">
                    <span class="text-primary">{{ $rasioStok }}% unit tersedia di ruang sarpras</span>
                    <span class="text-muted">{{ $unitDipinjam }} unit sedang dipinjam</span>
                </div>
                <div class="stock-meter-track" role="progressbar" aria-label="Persentase stok unit tersedia" aria-valuenow="{{ $rasioStok }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="stock-meter-fill" style="width: {{ $rasioStok }}%;"></div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top" style="border-color: var(--border) !important;">
                <span class="badge-pill-soft">
                    {{ $totalAlat }} Jenis Barang di Katalog
                </span>
                @if ($alatPerluPerhatian > 0)
                    <span class="badge-pill-soft badge-status-pending">
                        {{ $alatPerluPerhatian }} Jenis Perlu Perawatan
                    </span>
                @else
                    <span class="badge-pill-soft badge-status-disetujui">
                        Seluruh Barang Kondisi Baik
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="metric-ledger fill-row">
            <a href="{{ route('admin.peminjaman.index', ['status' => 'Disetujui']) }}" class="metric-cell">
                <div class="metric-cell-head">
                    <span class="metric-label">Peminjaman Aktif</span>
                    <span class="metric-icon-chip" style="background-color: #EFF6FF; color: #1D4ED8;">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="17" rx="2.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                            <path d="M8 2.5V5.5M16 2.5V5.5M8 12.5H16M8 16.5H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                </div>
                <div class="metric-value text-primary">{{ $peminjamanAktif }}</div>
                <div class="metric-note">
                    @if ($peminjamanPending > 0)
                        <span style="color: #92400E; font-weight: 700;">{{ $peminjamanPending }} permohonan menunggu persetujuan</span>
                    @else
                        Tidak ada antrean pengajuan baru
                    @endif
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="metric-cell">
                <div class="metric-cell-head">
                    <span class="metric-label">Pengguna Terdaftar</span>
                    <span class="metric-icon-chip" style="background-color: #ECFDF5; color: #065F46;">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="9.5" cy="8" r="3.5" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                            <path d="M3.5 19.5C3.5 16.4 6.1 14 9.5 14C12.9 14 15.5 16.4 15.5 19.5M16.5 9C18.2 9.5 19.5 11 19.5 12.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                </div>
                <div class="metric-value">{{ $totalUser }}</div>
                <div class="metric-note">Akun Admin, Petugas, Siswa, dan Guru</div>
            </a>

            <a href="{{ route('admin.pengembalian.index') }}" class="metric-cell">
                <div class="metric-cell-head">
                    <span class="metric-label">Kas Denda Tercatat</span>
                    <span class="metric-icon-chip" style="background-color: #FEF2F2; color: #991B1B;">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="3.5" y="6" width="17" height="13" rx="2.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                            <circle cx="12" cy="12.5" r="2.5" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </span>
                </div>
                <div class="metric-value is-currency" style="{{ $totalDenda > 0 ? 'color: #991B1B;' : '' }}">
                    Rp {{ number_format($totalDenda, 0, ',', '.') }}
                </div>
                <div class="metric-note">Akumulasi denda pengembalian terlambat</div>
            </a>
        </div>
    </div>
</div>

<!-- Main Data Workspaces -->
<div class="row g-4">
    <!-- Transaksi Peminjaman Terbaru -->
    <div class="col-lg-7">
        <section class="workspace-panel h-100 d-flex flex-column overflow-hidden" aria-labelledby="headingTransaksiTerbaru">
            <div class="workspace-panel-head">
                <div>
                    <h3 class="workspace-panel-title" id="headingTransaksiTerbaru">Transaksi Peminjaman Terbaru</h3>
                    <p class="workspace-panel-sub">Daftar pengajuan dan sirkulasi alat paling baru di sekolah</p>
                </div>
                <a href="{{ route('admin.peminjaman.index') }}" class="panel-link-btn">Semua Transaksi</a>
            </div>

            <div class="table-responsive flex-grow-1">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Alat yang Dipinjam</th>
                            <th>Peminjam</th>
                            <th>Jadwal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPeminjaman as $p)
                            @php
                                $userInitials = collect(explode(' ', trim($p->user->nama_lengkap ?? 'U')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'U';
                                $tglRencanaDash = \Carbon\Carbon::parse($p->tgl_rencana_kembali)->startOfDay();
                                $hariIniDash = now()->startOfDay();
                                $isOverdueDash = ($p->status === 'Disetujui') && $hariIniDash->gt($tglRencanaDash);
                                $telatHariDash = $isOverdueDash ? (int) abs($hariIniDash->diffInDays($tglRencanaDash, false)) : 0;

                                $statusClass = match($p->status) {
                                    'Disetujui' => $isOverdueDash ? 'badge-status-ditolak' : 'badge-status-disetujui',
                                    'Pending' => 'badge-status-pending',
                                    'Ditolak' => 'badge-status-ditolak',
                                    default => 'badge-status-dikembalikan',
                                };
                                $statusText = match($p->status) {
                                    'Pending' => 'Menunggu',
                                    'Disetujui' => $isOverdueDash ? 'Terlambat ' . $telatHariDash . ' Hari' : 'Dipinjam',
                                    default => $p->status,
                                };
                            @endphp
                            <tr style="{{ $isOverdueDash ? 'background-color: #FFFBFB;' : '' }}">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $p->alat ? $p->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                             alt="{{ $p->alat->nama_alat ?? 'Alat Sekolah' }}"
                                             width="50"
                                             height="50"
                                             class="item-thumb">
                                        <div>
                                            <div class="table-primary-text">{{ $p->alat->nama_alat ?? 'Data Alat Dihapus' }}</div>
                                            <div class="table-secondary-text">
                                                {{ $p->jumlah_pinjam }} unit ({{ $p->alat->kategori->nama_kategori ?? 'Umum' }})
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2.5">
                                        <div class="user-avatar-sm" aria-hidden="true">{{ $userInitials }}</div>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $p->user->nama_lengkap ?? 'Pengguna Dihapus' }}</div>
                                            <div class="table-secondary-text" style="margin-top: 0.08rem;">Akun: {{ $p->user->username ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark tabular-nums" style="font-size: 0.88rem;">
                                        {{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="table-secondary-text tabular-nums" style="margin-top: 0.08rem;">
                                        Batas: {{ \Carbon\Carbon::parse($p->tgl_rencana_kembali)->translatedFormat('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-pill-soft {{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state-box">
                                        <div class="empty-state-icon" aria-hidden="true">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" stroke-width="2"/>
                                                <path d="M8 12H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </div>
                                        <div class="empty-state-title">Belum ada transaksi peminjaman</div>
                                        <p class="empty-state-desc">Transaksi peminjaman dari siswa atau guru yang masuk akan langsung tercatat di tabel ini.</p>
                                        <a href="{{ route('admin.peminjaman.create') }}" class="btn-primary-action">Catat Peminjaman Baru</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Riwayat Aktivitas Sistem -->
    <div class="col-lg-5">
        <section class="workspace-panel h-100 d-flex flex-column overflow-hidden" aria-labelledby="headingAuditLog">
            <div class="workspace-panel-head">
                <div>
                    <h3 class="workspace-panel-title" id="headingAuditLog">Jejak Audit & Aktivitas</h3>
                    <p class="workspace-panel-sub">Catatan otomatis tindakan pengguna dan basis data</p>
                </div>
                <a href="{{ route('admin.logs.index') }}" class="panel-link-btn">Semua Riwayat</a>
            </div>

            <div class="flex-grow-1">
                @if ($recentLogs->isEmpty())
                    <div class="empty-state-box">
                        <div class="empty-state-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="2"/>
                                <path d="M12 8V12L14.5 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="empty-state-title">Belum ada aktivitas tercatat</div>
                        <p class="empty-state-desc mb-0">Setiap proses login, perubahan stok, dan persetujuan alat akan terekam otomatis di sini.</p>
                    </div>
                @else
                    <ul class="activity-feed">
                        @foreach ($recentLogs as $log)
                            @php
                                $logInitials = collect(explode(' ', trim($log->user->nama_lengkap ?? 'S')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'S';
                            @endphp
                            <li class="activity-row">
                                <div class="user-avatar-sm mt-0.5" aria-hidden="true">{{ $logInitials }}</div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between align-items-baseline gap-2 flex-wrap">
                                        <span class="fw-bold text-dark" style="font-size: 0.91rem;">
                                            {{ $log->user->nama_lengkap ?? 'Sistem Basis Data' }}
                                        </span>
                                        <span class="text-muted fw-semibold tabular-nums" style="font-size: 0.78rem;">
                                            {{ \Carbon\Carbon::parse($log->waktu)->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="activity-desc">{{ $log->deskripsi }}</p>
                                    <span class="activity-tag">{{ $log->aksi }}</span>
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
