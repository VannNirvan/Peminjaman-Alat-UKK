@extends('layouts.app')

@section('title', 'Pengembalian & Denda')

@section('content')
@php
    $activeFilter = $activeFilter ?? request('filter', '');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="dash-greeting mb-1" style="font-size: 1.4rem;">Pengembalian Barang & Perhitungan Denda</h2>
        <p class="dash-subtitle">Pantau alat sekolah yang belum dikembalikan dan proses serah terima fisik beserta denda otomatis.</p>
    </div>
</div>

<!-- Quick Filter Pills -->
<div class="d-flex flex-wrap align-items-center gap-2 mb-3" role="navigation" aria-label="Filter Pinjaman Aktif">
    <a href="{{ route('petugas.pengembalian.index', array_filter(['q' => request('q')])) }}"
       class="saas-page-link {{ $activeFilter === '' ? 'bg-primary text-white border-primary' : '' }}"
       style="height: 40px; padding: 0 0.95rem;">
        <span>Semua Belum Dikembalikan ({{ $semuaAktifCount ?? $pinjamanAktif->total() }})</span>
    </a>
    <a href="{{ route('petugas.pengembalian.index', array_filter(['filter' => 'terlambat', 'q' => request('q')])) }}"
       class="saas-page-link"
       style="height: 40px; padding: 0 0.95rem; {{ $activeFilter === 'terlambat' ? 'background-color: #991B1B; border-color: #991B1B; color: #FFFFFF;' : (($terlambatCount ?? 0) > 0 ? 'background-color: #FEF2F2; border-color: #FCA5A5; color: #991B1B;' : '') }}">
        <span>Melewati Batas Waktu ({{ $terlambatCount ?? 0 }})</span>
    </a>
</div>

<!-- Search Card -->
<div class="card-custom mb-4 p-3">
    <form action="{{ route('petugas.pengembalian.index') }}" method="GET" class="row g-2 align-items-center">
        @if ($activeFilter !== '')
            <input type="hidden" name="filter" value="{{ $activeFilter }}">
        @endif
        <div class="col-md-9">
            <label for="searchPetugasKembali" class="visually-hidden">Cari nama peminjam atau alat sekolah</label>
            <input type="text" id="searchPetugasKembali" name="q" class="form-control" placeholder="Cari nama peminjam atau alat sekolah yang sedang dipinjam..." value="{{ request('q') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Cari</button>
            <a href="{{ route('petugas.pengembalian.index') }}" class="btn-outline-action">Reset</a>
        </div>
    </form>
</div>

<!-- Active Loans Waiting for Return -->
<div class="workspace-panel mb-4 overflow-hidden">
    <div class="workspace-panel-head">
        <div>
            <h3 class="workspace-panel-title">
                {{ $activeFilter === 'terlambat' ? 'Daftar Alat Melewati Batas Pengembalian' : 'Daftar Alat Sedang Dipinjam (Belum Dikembalikan)' }}
            </h3>
            <p class="workspace-panel-sub">Diurutkan dari tanggal batas pengembalian paling mendesak</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 65px;">ID</th>
                    <th>Alat Sekolah</th>
                    <th>Peminjam</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Status Waktu</th>
                    <th class="text-end" style="width: 175px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pinjamanAktif as $p)
                    @php
                        $tglRencana = \Carbon\Carbon::parse($p->tgl_rencana_kembali)->startOfDay();
                        $hariIni = now()->startOfDay();
                        $isTerlambat = $hariIni->gt($tglRencana);
                        $selisih = (int) $hariIni->diffInDays($tglRencana, false);
                        $uInit = collect(explode(' ', trim($p->user->nama_lengkap ?? 'U')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'U';
                    @endphp
                    <tr style="{{ $isTerlambat ? 'background-color: #FFF9F9;' : '' }}">
                        <td class="font-mono text-muted fw-bold">#{{ $p->id_peminjaman }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $p->alat ? $p->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                     alt="{{ $p->alat->nama_alat ?? 'Alat Sekolah' }}"
                                     width="50"
                                     height="50"
                                     class="item-thumb">
                                <div>
                                    <div class="table-primary-text">{{ $p->alat->nama_alat ?? '-' }}</div>
                                    <div class="table-secondary-text text-primary fw-bold">{{ $p->jumlah_pinjam }} unit</div>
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
                        <td class="tabular-nums text-secondary fw-semibold">
                            {{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d M Y') }}
                        </td>
                        <td class="tabular-nums fw-bold" style="{{ $isTerlambat ? 'color: #991B1B;' : '' }}">
                            {{ $tglRencana->translatedFormat('d M Y') }}
                        </td>
                        <td>
                            @if ($isTerlambat)
                                <span class="badge-pill-soft badge-status-ditolak">
                                    Terlambat {{ abs($selisih) }} Hari
                                </span>
                            @elseif ($selisih === 0)
                                <span class="badge-pill-soft badge-status-pending">
                                    Batas Hari Ini
                                </span>
                            @else
                                <span class="badge-pill-soft badge-status-disetujui">
                                    Sisa {{ $selisih }} Hari
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('petugas.pengembalian.proses', $p->id_peminjaman) }}" class="btn-primary-action py-2 px-3" style="font-size: 0.83rem; min-height: 38px;">
                                <span>Proses Kembali</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state-box">
                                <div class="empty-state-title">
                                    {{ $activeFilter === 'terlambat' ? 'Tidak ada pinjaman yang terlambat' : 'Tidak ada alat yang sedang dipinjam' }}
                                </div>
                                <p class="empty-state-desc mb-0">
                                    {{ $activeFilter === 'terlambat' ? 'Seluruh peminjaman aktif masih berada dalam batas waktu pengembalian.' : 'Semua peralatan sekolah telah dikembalikan ke ruang sarpras.' }}
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pinjamanAktif->hasPages())
        <div class="p-3 bg-white border-top">
            {{ $pinjamanAktif->links() }}
        </div>
    @endif
</div>

<!-- Recent Returns Card -->
<div class="workspace-panel overflow-hidden">
    <div class="workspace-panel-head">
        <div>
            <h3 class="workspace-panel-title">Riwayat Pengembalian Terbaru</h3>
            <p class="workspace-panel-sub">5 pengembalian fisik terakhir yang telah selesai diverifikasi</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 65px;">ID</th>
                    <th>Alat Dikembalikan</th>
                    <th>Peminjam</th>
                    <th>Tgl Dikembalikan</th>
                    <th>Tagihan Denda</th>
                    <th>Kondisi Fisik</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPengembalian as $ret)
                    <tr>
                        <td class="font-mono text-muted fw-bold">#{{ $ret->id_pengembalian }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ ($ret->peminjaman && $ret->peminjaman->alat) ? $ret->peminjaman->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                     alt="{{ $ret->peminjaman->alat->nama_alat ?? 'Alat Sekolah' }}"
                                     width="50"
                                     height="50"
                                     class="item-thumb">
                                <div>
                                    <div class="table-primary-text">{{ $ret->peminjaman->alat->nama_alat ?? '-' }}</div>
                                    <div class="table-secondary-text">{{ $ret->peminjaman->jumlah_pinjam ?? 1 }} unit</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $ret->peminjaman->user->nama_lengkap ?? 'Pengguna' }}</div>
                        </td>
                        <td class="tabular-nums text-secondary fw-semibold">
                            {{ \Carbon\Carbon::parse($ret->tgl_kembali_aktual)->translatedFormat('d M Y') }}
                        </td>
                        <td>
                            <span class="fw-bold font-mono" style="{{ $ret->total_denda > 0 ? 'color: #991B1B;' : 'color: #065F46;' }}">
                                Rp {{ number_format($ret->total_denda, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>
                            @if ($ret->kondisi_kembali === 'Baik')
                                <span class="badge-pill-soft badge-status-disetujui">Baik</span>
                            @elseif ($ret->kondisi_kembali === 'Rusak Ringan')
                                <span class="badge-pill-soft badge-status-pending">Rusak Ringan</span>
                            @else
                                <span class="badge-pill-soft badge-status-ditolak">Rusak Berat</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pengembalian alat terbaru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
