@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Riwayat Aktivitas Pengguna</h4>
        <p class="text-secondary small mb-0">Catatan kronologis seluruh aktivitas peminjaman, pengembalian, dan perubahan data inventaris sekolah.</p>
    </div>
</div>

<!-- Search & Date Filter Card -->
<div class="card-custom mb-4 p-3">
    <form action="{{ route('admin.logs.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari aktivitas, keterangan, atau nama pengguna..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-2">
            <input type="date" name="tgl_mulai" class="form-control" title="Dari Tanggal" value="{{ request('tgl_mulai') }}">
        </div>
        <div class="col-md-2">
            <input type="date" name="tgl_selesai" class="form-control" title="Sampai Tanggal" value="{{ request('tgl_selesai') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Terapkan</button>
            <a href="{{ route('admin.logs.index') }}" class="btn-outline-action">Reset</a>
        </div>
    </form>
</div>

<!-- Log Table Card -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 65px;">ID</th>
                    <th style="width: 175px;">Waktu Aktivitas</th>
                    <th>Pengguna</th>
                    <th>Kategori Aktivitas</th>
                    <th>Rincian Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    @php
                        $uInit = collect(explode(' ', trim($log->user->nama_lengkap ?? 'S')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'S';
                    @endphp
                    <tr>
                        <td class="font-mono text-muted fw-semibold">#{{ $log->id_log }}</td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ \Carbon\Carbon::parse($log->waktu)->translatedFormat('d M Y') }}</div>
                            <div class="text-muted font-mono" style="font-size: 0.74rem;">{{ \Carbon\Carbon::parse($log->waktu)->format('H:i:s') }} WIB</div>
                        </td>
                        <td>
                            @if ($log->user)
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="user-avatar-sm me-2">{{ $uInit }}</div>
                                    <div>
                                        <div class="fw-semibold text-dark small">{{ $log->user->nama_lengkap }}</div>
                                        <span class="badge-pill-soft badge-role-{{ $log->user->role }}" style="font-size: 0.66rem; padding: 1px 7px;">
                                            {{ ucfirst($log->user->role) }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <span class="badge-pill-soft badge-status-disetujui">
                                    <span class="status-dot" style="background-color: #10B981;"></span>
                                    Update Otomatis
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-pill-soft">{{ $log->aksi }}</span>
                        </td>
                        <td>
                            <div class="text-secondary small">{{ $log->deskripsi }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">
                            <i data-lucide="history" class="text-secondary d-block mx-auto mb-2" style="width: 30px; height: 30px;"></i>
                            Belum ada riwayat aktivitas yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
