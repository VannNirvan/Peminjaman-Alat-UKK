@extends('layouts.app')

@section('title', 'Pengembalian & Denda')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="dash-greeting mb-1" style="font-size: 1.4rem;">Data Pengembalian & Pembayaran Denda</h2>
        <p class="dash-subtitle">Riwayat penyelesaian pengembalian barang sekolah, pemeriksaan kondisi fisik, dan rekap denda keterlambatan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.peminjaman.index', ['status' => 'Terlambat']) }}" class="btn-outline-action">
            <span>Cek Belum Kembali</span>
        </a>
        <a href="{{ route('admin.pengembalian.create') }}" class="btn-primary-action">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
            </svg>
            <span>Input Pengembalian Baru</span>
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card-custom mb-4 p-3">
    <form action="{{ route('admin.pengembalian.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <label for="searchKembali" class="visually-hidden">Cari nama peminjam atau alat sekolah</label>
            <input type="text" id="searchKembali" name="q" class="form-control" placeholder="Cari nama peminjam atau alat sekolah..." value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <label for="kondisiFilter" class="visually-hidden">Filter kondisi barang</label>
            <select id="kondisiFilter" name="kondisi" class="form-select">
                <option value="">Semua Kondisi Barang</option>
                <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Rusak Ringan" {{ request('kondisi') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="Rusak Berat" {{ request('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Filter</button>
            <a href="{{ route('admin.pengembalian.index') }}" class="btn-outline-action">Reset</a>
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
                    <th>Alat & Peminjam</th>
                    <th>Tgl Dikembalikan</th>
                    <th>Ketepatan Waktu</th>
                    <th>Tagihan Denda</th>
                    <th>Kondisi Fisik</th>
                    <th>Catatan Pemeriksaan</th>
                    <th class="text-end" style="width: 115px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengembalian as $ret)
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
                                    <div class="table-primary-text">
                                        {{ $ret->peminjaman->alat->nama_alat ?? 'Alat Dihapus' }}
                                    </div>
                                    <div class="table-secondary-text">
                                        <span class="text-primary fw-bold">{{ $ret->peminjaman->jumlah_pinjam ?? 1 }} unit</span>
                                        <span>oleh {{ $ret->peminjaman->user->nama_lengkap ?? 'Pengguna Dihapus' }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark tabular-nums" style="font-size: 0.88rem;">
                                {{ \Carbon\Carbon::parse($ret->tgl_kembali_aktual)->translatedFormat('d M Y') }}
                            </div>
                            @if ($ret->peminjaman)
                                <div class="table-secondary-text tabular-nums" style="margin-top: 0.08rem;">
                                    Batas: {{ \Carbon\Carbon::parse($ret->peminjaman->tgl_rencana_kembali)->translatedFormat('d M Y') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if ($ret->terlambat_hari > 0)
                                <span class="badge-pill-soft badge-status-ditolak">
                                    Terlambat {{ $ret->terlambat_hari }} Hari
                                </span>
                            @else
                                <span class="badge-pill-soft badge-status-disetujui">
                                    Tepat Waktu
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold font-mono" style="font-size: 0.9rem; {{ $ret->total_denda > 0 ? 'color: #991B1B;' : 'color: #065F46;' }}">
                                Rp {{ number_format($ret->total_denda, 0, ',', '.') }}
                            </div>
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
                        <td style="max-width: 240px;">
                            <span class="text-secondary fw-medium" style="font-size: 0.85rem;">
                                {{ $ret->catatan ?: '-' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.pengembalian.edit', $ret->id_pengembalian) }}" class="btn btn-sm btn-light border p-1.5 text-secondary" aria-label="Edit pengembalian #{{ $ret->id_pengembalian }}" title="Edit Pengembalian">
                                    <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-light border p-1.5 text-danger" aria-label="Hapus pengembalian #{{ $ret->id_pengembalian }}" title="Hapus Pengembalian" data-bs-toggle="modal" data-bs-target="#delRet{{ $ret->id_pengembalian }}">
                                    <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                </button>
                            </div>

                            <!-- Modal Konfirmasi Hapus -->
                            <div class="modal fade" id="delRet{{ $ret->id_pengembalian }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title fs-6 fw-bold text-danger">Konfirmasi Hapus Pengembalian</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body py-4">
                                            <p class="small text-secondary mb-0">
                                                Apakah Anda yakin ingin menghapus data pengembalian <strong>ID #{{ $ret->id_pengembalian }}</strong>? Status peminjaman terkait akan dikembalikan menjadi aktif ('Disetujui').
                                            </p>
                                        </div>
                                        <div class="modal-footer border-top bg-light">
                                            <button type="button" class="btn-outline-action" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('admin.pengembalian.destroy', $ret->id_pengembalian) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger px-3 py-2 rounded-2 fw-semibold">Hapus Pengembalian</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state-box">
                                <div class="empty-state-title">Belum ada data pengembalian</div>
                                <p class="empty-state-desc mb-0">Setiap penyelesaian pengembalian barang akan tercatat lengkap bersama perhitungan dendanya di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pengembalian->hasPages())
        <div class="p-3 bg-white border-top">
            {{ $pengembalian->links() }}
        </div>
    @endif
</div>
@endsection
