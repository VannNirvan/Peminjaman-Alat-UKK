@extends('layouts.app')

@section('title', 'Inventaris Alat Sekolah')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Inventaris Alat Sekolah</h4>
        <p class="text-secondary small mb-0">Kelola data barang sekolah, ketersediaan stok unit, kondisi fisik, dan tarif denda harian.</p>
    </div>
    <div>
        <a href="{{ route('admin.alat.create') }}" class="btn-primary-action">
            <i data-lucide="plus-circle" style="width: 16px; height: 16px;"></i>
            <span>Tambah Alat Baru</span>
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card-custom p-3 mb-4">
    <form action="{{ route('admin.alat.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari nama atau kode alat..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="id_kategori" class="form-select">
                <option value="">Semua Kategori Alat</option>
                @foreach ($kategoriList as $k)
                    <option value="{{ $k->id_kategori }}" {{ request('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="kondisi" class="form-select">
                <option value="">Semua Kondisi Fisik</option>
                <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik (Siap Pakai)</option>
                <option value="Rusak Ringan" {{ request('kondisi') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="Rusak Berat" {{ request('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Filter</button>
            <a href="{{ route('admin.alat.index') }}" class="btn-outline-action">Reset</a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-custom overflow-hidden">
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 55px;">#</th>
                    <th>Data Barang & Kode</th>
                    <th>Kategori</th>
                    <th>Stok Tersedia</th>
                    <th>Tarif Denda</th>
                    <th>Kondisi</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($alat as $index => $item)
                    <tr>
                        <td class="text-muted small">{{ $alat->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->nama_alat }}" width="50" height="50" class="item-thumb">
                                <div>
                                    <div class="fw-bold text-dark">{{ $item->nama_alat }}</div>
                                    <div class="font-mono text-primary" style="font-size: 0.75rem;">{{ $item->kode_alat }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-pill-soft">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span>
                            <div class="text-muted mt-1" style="font-size: 0.78rem; font-weight: 600;">{{ $item->ruangan }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge-pill-soft {{ $item->stok_tersedia > 0 ? 'badge-status-disetujui' : 'badge-status-ditolak' }}">
                                    <span class="status-dot" style="background-color: {{ $item->stok_tersedia > 0 ? '#10B981' : '#EF4444' }};"></span>
                                    {{ $item->stok_tersedia }} Tersedia
                                </span>
                                <span class="text-muted small">dari {{ $item->stok_total }} unit</span>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-danger small font-mono">
                                Rp {{ number_format($item->denda_per_hari, 0, ',', '.') }}<span class="text-muted fw-normal">/hari</span>
                            </div>
                        </td>
                        <td>
                            @if ($item->kondisi === 'Baik')
                                <span class="badge-pill-soft badge-status-disetujui">Baik</span>
                            @elseif ($item->kondisi === 'Rusak Ringan')
                                <span class="badge-pill-soft badge-status-pending">Rusak Ringan</span>
                            @else
                                <span class="badge-pill-soft badge-status-ditolak">Rusak Berat</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.alat.edit', $item->id_alat) }}" class="btn btn-sm btn-light border p-1.5 text-secondary" title="Edit Alat">
                                    <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-light border p-1.5 text-danger" title="Hapus Alat" data-bs-toggle="modal" data-bs-target="#delAlat{{ $item->id_alat }}">
                                    <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                </button>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="delAlat{{ $item->id_alat }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title fs-6 fw-bold text-danger d-flex align-items-center gap-2">
                                                <i data-lucide="alert-triangle" style="width: 18px; height: 18px;"></i>
                                                <span>Konfirmasi Hapus Alat</span>
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body py-4">
                                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-3">
                                                <img src="{{ $item->image_url }}" alt="{{ $item->nama_alat }}" class="item-thumb">
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $item->nama_alat }}</div>
                                                    <div class="font-mono text-muted small">{{ $item->kode_alat }}</div>
                                                </div>
                                            </div>
                                            <p class="small text-secondary mb-0">
                                                Apakah Anda yakin ingin menghapus data alat ini dari katalog sekolah?
                                            </p>
                                        </div>
                                        <div class="modal-footer border-top bg-light">
                                            <button type="button" class="btn-outline-action" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('admin.alat.destroy', $item->id_alat) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger px-3 py-2 rounded-2 fw-semibold">Hapus Permanen</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted small">
                            <i data-lucide="package" class="text-secondary d-block mx-auto mb-2" style="width: 30px; height: 30px;"></i>
                            Tidak ditemukan data alat yang cocok dengan kata kunci atau filter saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($alat->hasPages())
        <div class="p-3 border-top bg-white">
            {{ $alat->links() }}
        </div>
    @endif
</div>
@endsection
