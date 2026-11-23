@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
@php
    $activeStatus = $activeStatus ?? request('status', '');
@endphp

<!-- Header Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="dash-greeting mb-1" style="font-size: 1.4rem;">Data Peminjaman Alat Sekolah</h2>
        <p class="dash-subtitle">Kelola seluruh pengajuan, pantau barang yang belum dikembalikan, dan tindak lanjuti keterlambatan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.pengembalian.create') }}" class="btn-outline-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M9 14L4 9L9 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M20 20V13C20 10.8 18.2 9 16 9H4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>Catat Pengembalian</span>
        </a>
        <a href="{{ route('admin.peminjaman.create') }}" class="btn-primary-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
            </svg>
            <span>Input Peminjaman Baru</span>
        </a>
    </div>
</div>

<!-- Quick Status Filter Pills -->
<div class="d-flex flex-wrap align-items-center gap-2 mb-3" role="navigation" aria-label="Filter Cepat Status Peminjaman">
    <a href="{{ route('admin.peminjaman.index', array_filter(['q' => request('q')])) }}"
       class="saas-page-link {{ $activeStatus === '' ? 'bg-primary text-white border-primary' : '' }}"
       style="height: 40px; padding: 0 0.95rem;">
        <span>Semua ({{ $counts['semua'] ?? 0 }})</span>
    </a>
    <a href="{{ route('admin.peminjaman.index', array_filter(['status' => 'Terlambat', 'q' => request('q')])) }}"
       class="saas-page-link"
       style="height: 40px; padding: 0 0.95rem; {{ $activeStatus === 'Terlambat' ? 'background-color: #991B1B; border-color: #991B1B; color: #FFFFFF;' : (($counts['terlambat'] ?? 0) > 0 ? 'background-color: #FEF2F2; border-color: #FCA5A5; color: #991B1B;' : '') }}">
        <span>Melewati Batas / Belum Kembali ({{ $counts['terlambat'] ?? 0 }})</span>
    </a>
    <a href="{{ route('admin.peminjaman.index', array_filter(['status' => 'Disetujui', 'q' => request('q')])) }}"
       class="saas-page-link {{ $activeStatus === 'Disetujui' ? 'bg-primary text-white border-primary' : '' }}"
       style="height: 40px; padding: 0 0.95rem;">
        <span>Sedang Dipinjam ({{ $counts['aktif'] ?? 0 }})</span>
    </a>
    <a href="{{ route('admin.peminjaman.index', array_filter(['status' => 'Pending', 'q' => request('q')])) }}"
       class="saas-page-link {{ $activeStatus === 'Pending' ? 'bg-primary text-white border-primary' : '' }}"
       style="height: 40px; padding: 0 0.95rem;">
        <span>Menunggu Persetujuan ({{ $counts['pending'] ?? 0 }})</span>
    </a>
    <a href="{{ route('admin.peminjaman.index', array_filter(['status' => 'Dikembalikan', 'q' => request('q')])) }}"
       class="saas-page-link {{ $activeStatus === 'Dikembalikan' ? 'bg-primary text-white border-primary' : '' }}"
       style="height: 40px; padding: 0 0.95rem;">
        <span>Sudah Dikembalikan ({{ $counts['dikembalikan'] ?? 0 }})</span>
    </a>
</div>

@if ($activeStatus === 'Terlambat')
    <div class="dash-alert-strip is-danger mb-4" role="region" aria-label="Keterangan Filter Keterlambatan">
        <div class="d-flex align-items-center gap-3">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="flex-shrink-0" aria-hidden="true">
                <path d="M12 3.8L21.2 19.5H2.8L12 3.8Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <path d="M12 9.8V13.8M12 16.8H12.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            <div>
                <div class="fw-bold" style="font-size: 0.94rem;">Daftar Barang yang Belum Dikembalikan & Melewati Batas Tanggal</div>
                <div style="font-size: 0.85rem; font-weight: 600;">Klik tombol <strong>Proses Kembali</strong> pada baris terkait apabila barang fisik sudah diserahkan ke ruang sarpras.</div>
            </div>
        </div>
        <a href="{{ route('admin.peminjaman.index') }}" class="btn-table-action" style="border-color: #FCA5A5; color: #991B1B;">
            <span>Tampilkan Semua</span>
        </a>
    </div>
@endif

<!-- Search & Status Filter Card -->
<div class="card-custom p-3 mb-4">
    <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <label for="searchPinjam" class="visually-hidden">Cari nama peminjam atau alat sekolah</label>
            <input type="text" id="searchPinjam" name="q" class="form-control" placeholder="Cari nama peminjam, username, atau nama alat..." value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <label for="statusFilterPinjam" class="visually-hidden">Filter status peminjaman</label>
            <select id="statusFilterPinjam" name="status" class="form-select">
                <option value="">Semua Status Peminjaman</option>
                <option value="Terlambat" {{ $activeStatus === 'Terlambat' ? 'selected' : '' }}>Melewati Batas Waktu (Belum Dikembalikan)</option>
                <option value="Disetujui" {{ $activeStatus === 'Disetujui' ? 'selected' : '' }}>Disetujui (Sedang Dipinjam)</option>
                <option value="Pending" {{ $activeStatus === 'Pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                <option value="Dikembalikan" {{ $activeStatus === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan (Selesai)</option>
                <option value="Ditolak" {{ $activeStatus === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Terapkan</button>
            <a href="{{ route('admin.peminjaman.index') }}" class="btn-outline-action">Reset</a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="workspace-panel overflow-hidden">
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 65px;">ID</th>
                    <th>Alat & Keperluan</th>
                    <th>Peminjam</th>
                    <th>Jadwal & Batas Waktu</th>
                    <th>Status Pengembalian</th>
                    <th>Petugas</th>
                    <th class="text-end" style="width: 210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $p)
                    @php
                        $uInit = collect(explode(' ', trim($p->user->nama_lengkap ?? 'U')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'U';
                        $tglRencana = \Carbon\Carbon::parse($p->tgl_rencana_kembali)->startOfDay();
                        $hariIni = now()->startOfDay();
                        $isUnreturned = ($p->status === 'Disetujui');
                        $isTerlambat = $isUnreturned && $hariIni->gt($tglRencana);
                        $selisihHari = (int) $hariIni->diffInDays($tglRencana, false);
                        $hariTelat = $isTerlambat ? abs($selisihHari) : 0;
                        $estDenda = $isTerlambat && $p->alat ? ($hariTelat * (float) $p->alat->denda_per_hari * (int) $p->jumlah_pinjam) : 0;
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
                                    <div class="table-primary-text">{{ $p->alat->nama_alat ?? 'Alat Dihapus' }}</div>
                                    <div class="table-secondary-text">
                                        <span class="text-primary fw-bold">{{ $p->jumlah_pinjam }} unit</span>
                                        @if ($p->keperluan)
                                            <span>({{ \Illuminate\Support\Str::limit($p->keperluan, 42) }})</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <div class="user-avatar-sm" aria-hidden="true">{{ $uInit }}</div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $p->user->nama_lengkap ?? 'Pengguna Dihapus' }}</div>
                                    <div class="table-secondary-text" style="margin-top: 0.08rem;">Akun: {{ $p->user->username ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark tabular-nums" style="font-size: 0.88rem;">
                                Pinjam: {{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d M Y') }}
                            </div>
                            <div class="tabular-nums fw-semibold mt-0.5" style="font-size: 0.83rem; {{ $isTerlambat ? 'color: #991B1B; font-weight: 800;' : 'color: var(--text-muted);' }}">
                                Batas: {{ $tglRencana->translatedFormat('d M Y') }}
                            </div>
                        </td>
                        <td>
                            @if ($isTerlambat)
                                <div class="d-flex flex-column align-items-start gap-1">
                                    <span class="badge-pill-soft badge-status-ditolak">
                                        Belum Kembali (Telat {{ $hariTelat }} Hari)
                                    </span>
                                    <span class="font-mono fw-bold" style="font-size: 0.78rem; color: #991B1B;">
                                        Est. Denda: Rp {{ number_format($estDenda, 0, ',', '.') }}
                                    </span>
                                </div>
                            @elseif ($isUnreturned)
                                <div class="d-flex flex-column align-items-start gap-1">
                                    <span class="badge-pill-soft badge-status-disetujui">
                                        Sedang Dipinjam
                                    </span>
                                    <span class="table-secondary-text" style="font-size: 0.78rem; margin-top: 0;">
                                        {{ $selisihHari === 0 ? 'Jatuh tempo hari ini' : 'Sisa ' . $selisihHari . ' hari' }}
                                    </span>
                                </div>
                            @elseif ($p->status === 'Pending')
                                <span class="badge-pill-soft badge-status-pending">
                                    Menunggu Persetujuan
                                </span>
                            @elseif ($p->status === 'Ditolak')
                                <span class="badge-pill-soft badge-status-ditolak">
                                    Ditolak
                                </span>
                            @else
                                <span class="badge-pill-soft badge-status-dikembalikan">
                                    Sudah Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold text-secondary" style="font-size: 0.86rem;">{{ $p->petugas->nama_lengkap ?? 'Belum diproses' }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-1.5">
                                @if ($isUnreturned)
                                    <a href="{{ route('admin.pengembalian.create', ['id_peminjaman' => $p->id_peminjaman]) }}"
                                       class="btn-table-action"
                                       style="{{ $isTerlambat ? 'background-color: #FEF2F2; border-color: #FCA5A5; color: #991B1B;' : '' }}"
                                       title="Catat Pengembalian Barang Ini">
                                        <span>Proses Kembali</span>
                                    </a>
                                @endif
                                <a href="{{ route('admin.peminjaman.edit', $p->id_peminjaman) }}" class="btn btn-sm btn-light border p-1.5 text-secondary" aria-label="Edit transaksi #{{ $p->id_peminjaman }}" title="Edit Transaksi">
                                    <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-light border p-1.5 text-danger" aria-label="Hapus transaksi #{{ $p->id_peminjaman }}" title="Hapus Transaksi" data-bs-toggle="modal" data-bs-target="#delPinjam{{ $p->id_peminjaman }}">
                                    <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                </button>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="delPinjam{{ $p->id_peminjaman }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title fs-6 fw-bold text-danger">Konfirmasi Hapus Peminjaman</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body py-4">
                                            Apakah Anda yakin ingin menghapus data transaksi peminjaman <strong>ID #{{ $p->id_peminjaman }}</strong> ({{ $p->user->nama_lengkap ?? '' }}, {{ $p->alat->nama_alat ?? '' }})?
                                        </div>
                                        <div class="modal-footer border-top bg-light">
                                            <button type="button" class="btn-outline-action" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('admin.peminjaman.destroy', $p->id_peminjaman) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger px-3 py-2 rounded-2 fw-semibold">Hapus Transaksi</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state-box">
                                <div class="empty-state-title">Tidak ada transaksi yang sesuai filter</div>
                                <p class="empty-state-desc">Ubah pilihan status atau kata kunci pencarian untuk melihat transaksi lainnya.</p>
                                <a href="{{ route('admin.peminjaman.index') }}" class="btn-outline-action">Tampilkan Semua Transaksi</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($peminjaman->hasPages())
        <div class="p-3 border-top bg-white">
            {{ $peminjaman->links() }}
        </div>
    @endif
</div>
@endsection
