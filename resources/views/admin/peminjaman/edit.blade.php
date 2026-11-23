@extends('layouts.app')

@section('title', 'Edit Data Peminjaman')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.peminjaman.index') }}" class="btn-outline-action mb-2 py-1.5 px-3" style="font-size: 0.78rem;">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Data Peminjaman</span>
    </a>
    <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Perbarui Transaksi Peminjaman #{{ $peminjaman->id_peminjaman }}</h4>
    <p class="text-secondary small mb-0">Sesuaikan status persetujuan, batas tanggal pengembalian, atau keterangan peminjaman.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom p-4">
            <!-- Info Peminjam & Alat (Visual Preview) -->
            <div class="p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $peminjaman->alat ? $peminjaman->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                         alt="{{ $peminjaman->alat->nama_alat ?? 'Alat' }}"
                         class="item-thumb-lg">
                    <div>
                        <div class="fw-bold text-dark">{{ $peminjaman->alat->nama_alat ?? '-' }}</div>
                        <div class="small text-primary fw-semibold">{{ $peminjaman->jumlah_pinjam }} Unit Dipinjam</div>
                        <div class="small text-secondary">Peminjam: <strong>{{ $peminjaman->user->nama_lengkap ?? '-' }}</strong> (&#64;{{ $peminjaman->user->username ?? '-' }})</div>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tgl_pinjam" class="form-label fw-semibold small text-dark">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_pinjam') is-invalid @enderror"
                               id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', $peminjaman->tgl_pinjam->format('Y-m-d')) }}" required>
                        @error('tgl_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tgl_rencana_kembali" class="form-label fw-semibold small text-dark">Batas Tanggal Kembali <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_rencana_kembali') is-invalid @enderror"
                               id="tgl_rencana_kembali" name="tgl_rencana_kembali" value="{{ old('tgl_rencana_kembali', $peminjaman->tgl_rencana_kembali->format('Y-m-d')) }}" required>
                        @error('tgl_rencana_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold small text-dark">Status Peminjaman <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="Pending" {{ old('status', $peminjaman->status) === 'Pending' ? 'selected' : '' }}>Menunggu Persetujuan (Pending)</option>
                            <option value="Disetujui" {{ old('status', $peminjaman->status) === 'Disetujui' ? 'selected' : '' }}>Disetujui (Sedang Dipinjam)</option>
                            <option value="Ditolak" {{ old('status', $peminjaman->status) === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="Dikembalikan" {{ old('status', $peminjaman->status) === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan (Selesai)</option>
                        </select>
                        <div class="form-text small text-muted">Perubahan status akan menyesuaikan stok alat secara otomatis.</div>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="keperluan" class="form-label fw-semibold small text-dark">Keperluan Kegiatan</label>
                        <input type="text" class="form-control @error('keperluan') is-invalid @enderror"
                               id="keperluan" name="keperluan" value="{{ old('keperluan', $peminjaman->keperluan) }}">
                        @error('keperluan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn-outline-action">Batal</a>
                    <button type="submit" class="btn-primary-action px-4">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
