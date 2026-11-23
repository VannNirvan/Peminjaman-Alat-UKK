@extends('layouts.app')

@section('title', 'Kategori Alat')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Kategori Alat Sekolah</h4>
        <p class="text-secondary small mb-0">Kelompokkan jenis perlengkapan sekolah berdasarkan fungsi pembelajaran, laboratorium, dan ekstrakurikuler.</p>
    </div>
    <div>
        <a href="{{ route('admin.kategori.create') }}" class="btn-primary-action">
            <i data-lucide="folder-plus" style="width: 16px; height: 16px;"></i>
            <span>Tambah Kategori Baru</span>
        </a>
    </div>
</div>

<!-- Search Bar -->
<div class="card-custom p-3 mb-4">
    <form action="{{ route('admin.kategori.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari nama kategori alat sekolah..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Cari</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn-outline-action">Reset</a>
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
                    <th>Nama Kategori</th>
                    <th>Deskripsi Kategori</th>
                    <th>Jumlah Alat</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $index => $k)
                    <tr>
                        <td class="text-muted small">{{ $kategori->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <div class="stat-icon-wrapper me-2" style="width: 36px; height: 36px; background-color: #EFF6FF; color: #2563EB;">
                                    <i data-lucide="folder-kanban" style="width: 17px; height: 17px;"></i>
                                </div>
                                <span class="fw-bold text-dark">{{ $k->nama_kategori }}</span>
                            </div>
                        </td>
                        <td class="text-secondary small">
                            {{ $k->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}
                        </td>
                        <td>
                            <span class="badge-pill-soft badge-role-peminjam">
                                <i data-lucide="package" style="width: 13px; height: 13px;"></i>
                                {{ $k->alat_count }} Alat
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.kategori.edit', $k->id_kategori) }}" class="btn btn-sm btn-light border p-1.5 text-secondary" title="Edit Kategori">
                                    <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-light border p-1.5 text-danger" title="Hapus Kategori" data-bs-toggle="modal" data-bs-target="#delKat{{ $k->id_kategori }}">
                                    <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                </button>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="delKat{{ $k->id_kategori }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title fs-6 fw-bold text-danger d-flex align-items-center gap-2">
                                                <i data-lucide="alert-triangle" style="width: 18px; height: 18px;"></i>
                                                <span>Konfirmasi Hapus Kategori</span>
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body py-4">
                                            @if ($k->alat_count > 0)
                                                <div class="p-3 rounded-3 small" style="background-color: #FFFBEB; border: 1px solid #FDE68A; color: #92400E;">
                                                    <strong>Tidak Dapat Dihapus:</strong> Kategori <strong>{{ $k->nama_kategori }}</strong> masih memiliki <strong>{{ $k->alat_count }} data alat</strong>. Pindahkan atau hapus alat terkait terlebih dahulu.
                                                </div>
                                            @else
                                                Apakah Anda yakin ingin menghapus kategori <strong>{{ $k->nama_kategori }}</strong>?
                                            @endif
                                        </div>
                                        <div class="modal-footer border-top bg-light">
                                            <button type="button" class="btn-outline-action" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('admin.kategori.destroy', $k->id_kategori) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger px-3 py-2 rounded-2 fw-semibold" {{ $k->alat_count > 0 ? 'disabled' : '' }}>
                                                    Hapus Kategori
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">
                            <i data-lucide="folder-kanban" class="text-secondary d-block mx-auto mb-2" style="width: 30px; height: 30px;"></i>
                            Belum ada kategori alat yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($kategori->hasPages())
        <div class="p-3 border-top bg-white">
            {{ $kategori->links() }}
        </div>
    @endif
</div>
@endsection
