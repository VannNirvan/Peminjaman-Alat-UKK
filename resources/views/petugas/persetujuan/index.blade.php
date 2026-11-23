@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Persetujuan Peminjaman Alat</h4>
        <p class="text-secondary small mb-0">Periksa permohonan peminjaman dari siswa dan guru serta ketersediaan stok barang di ruang sarpras.</p>
    </div>
</div>

<!-- Search Card -->
<div class="card-custom mb-4 p-3">
    <form action="{{ route('petugas.persetujuan.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari nama peminjam atau nama alat sekolah..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Cari</button>
            <a href="{{ route('petugas.persetujuan.index') }}" class="btn-outline-action">Reset</a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 65px;">ID</th>
                    <th>Alat yang Diminta</th>
                    <th>Peminjam</th>
                    <th>Stok Tersedia</th>
                    <th>Jadwal Pinjam</th>
                    <th>Keperluan Kegiatan</th>
                    <th class="text-end" style="width: 190px;">Keputusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuanPending as $p)
                    @php
                        $stokCukup = ($p->alat && $p->alat->stok_tersedia >= $p->jumlah_pinjam);
                        $uInit = collect(explode(' ', trim($p->user->nama_lengkap ?? 'U')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'U';
                    @endphp
                    <tr>
                        <td class="font-mono text-muted fw-semibold">#{{ $p->id_peminjaman }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $p->alat ? $p->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                     alt="{{ $p->alat->nama_alat ?? 'Alat' }}"
                                     class="item-thumb">
                                <div>
                                    <div class="fw-bold text-dark">{{ $p->alat->nama_alat ?? '-' }}</div>
                                    <span class="text-primary small fw-semibold">{{ $p->jumlah_pinjam }} Unit diminta</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar-sm">{{ $uInit }}</div>
                                <div>
                                    <div class="fw-semibold text-dark small">{{ $p->user->nama_lengkap ?? 'User' }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">&#64;{{ $p->user->username ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($p->alat)
                                <span class="badge-pill-soft {{ $stokCukup ? 'badge-status-disetujui' : 'badge-status-ditolak' }}">
                                    <span class="status-dot" style="background-color: {{ $stokCukup ? '#10B981' : '#EF4444' }};"></span>
                                    {{ $p->alat->stok_tersedia }} / {{ $p->alat->stok_total }} unit
                                </span>
                            @else
                                <span class="badge-pill-soft badge-status-pending">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="small text-dark fw-semibold">
                                {{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d M Y') }}
                            </div>
                            <div class="small text-muted">
                                s/d {{ \Carbon\Carbon::parse($p->tgl_rencana_kembali)->translatedFormat('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <span class="small text-secondary">{{ $p->keperluan ?? '-' }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1.5">
                                <form action="{{ route('petugas.persetujuan.setujui', $p->id_peminjaman) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-2 px-2.5 py-1.5 d-inline-flex align-items-center gap-1" {{ !$stokCukup ? 'disabled' : '' }} title="{{ $stokCukup ? 'Setujui Peminjaman' : 'Stok tidak mencukupi' }}">
                                        <i data-lucide="check" style="width: 14px; height: 14px;"></i>
                                        <span style="font-size: 0.78rem;">Setujui</span>
                                    </button>
                                </form>

                                <button type="button" class="btn btn-sm btn-outline-danger rounded-2 px-2.5 py-1.5 ms-1" data-bs-toggle="modal" data-bs-target="#tolakModal{{ $p->id_peminjaman }}" title="Tolak Peminjaman">
                                    <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                                </button>
                            </div>

                            <!-- Modal Tolak Peminjaman -->
                            <div class="modal fade" id="tolakModal{{ $p->id_peminjaman }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                                        <form action="{{ route('petugas.persetujuan.tolak', $p->id_peminjaman) }}" method="POST">
                                            @csrf
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title fs-6 fw-bold text-danger">Tolak Pengajuan Peminjaman #{{ $p->id_peminjaman }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body py-4">
                                                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-3">
                                                    <img src="{{ $p->alat ? $p->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                                         alt="{{ $p->alat->nama_alat ?? '' }}"
                                                         class="item-thumb">
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $p->alat->nama_alat ?? '' }}</div>
                                                        <div class="text-secondary small">Peminjam: {{ $p->user->nama_lengkap ?? '' }} ({{ $p->jumlah_pinjam }} unit)</div>
                                                    </div>
                                                </div>
                                                <label for="alasan{{ $p->id_peminjaman }}" class="form-label small fw-semibold text-dark">Alasan Penolakan (Opsional)</label>
                                                <textarea class="form-control" id="alasan{{ $p->id_peminjaman }}" name="alasan" rows="3" placeholder="Contoh: Alat sedang digunakan untuk ujian praktik sekolah..."></textarea>
                                            </div>
                                            <div class="modal-footer border-top bg-light">
                                                <button type="button" class="btn-outline-action" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger btn-sm px-3 py-2 rounded-2 fw-semibold">Tolak Pengajuan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted small">
                            <i data-lucide="check-circle-2" class="text-success d-block mx-auto mb-2" style="width: 30px; height: 30px;"></i>
                            Tidak ada pengajuan peminjaman baru yang menunggu persetujuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pengajuanPending->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $pengajuanPending->links() }}
        </div>
    @endif
</div>
@endsection
