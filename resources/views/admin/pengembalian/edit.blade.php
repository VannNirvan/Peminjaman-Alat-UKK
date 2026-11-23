@extends('layouts.app')

@section('title', 'Edit Data Pengembalian')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.pengembalian.index') }}" class="btn-outline-action mb-2 py-1.5 px-3" style="font-size: 0.78rem;">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Data Pengembalian</span>
    </a>
    <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Perbarui Data Pengembalian #{{ $pengembalian->id_pengembalian }}</h4>
    <p class="text-secondary small mb-0">Sesuaikan nominal denda atau kondisi fisik pengembalian alat sekolah.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom p-4">
            <!-- Informasi Singkat Transaksi dengan Foto Alat -->
            <div class="p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ ($pengembalian->peminjaman && $pengembalian->peminjaman->alat) ? $pengembalian->peminjaman->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                         alt="{{ $pengembalian->peminjaman->alat->nama_alat ?? 'Alat' }}"
                         class="item-thumb-lg">
                    <div>
                        <div class="fw-bold text-dark">{{ $pengembalian->peminjaman->alat->nama_alat ?? '-' }} ({{ $pengembalian->peminjaman->jumlah_pinjam ?? 1 }} Unit)</div>
                        <div class="small text-secondary">Peminjam: <strong>{{ $pengembalian->peminjaman->user->nama_lengkap ?? '-' }}</strong></div>
                        <div class="small text-muted">Dikembalikan: {{ \Carbon\Carbon::parse($pengembalian->tgl_kembali_aktual)->translatedFormat('d F Y') }}</div>
                    </div>
                </div>
                <div>
                    <span class="badge-pill-soft {{ $pengembalian->terlambat_hari > 0 ? 'badge-status-ditolak' : 'badge-status-disetujui' }}">
                        {{ $pengembalian->terlambat_hari > 0 ? 'Terlambat ' . $pengembalian->terlambat_hari . ' Hari' : 'Tepat Waktu' }}
                    </span>
                </div>
            </div>

            <form action="{{ route('admin.pengembalian.update', $pengembalian->id_pengembalian) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="total_denda" class="form-label fw-semibold small text-dark">Tagihan Denda (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">Rp</span>
                            <input type="number" step="500" class="form-control border-start-0 ps-1 font-mono @error('total_denda') is-invalid @enderror"
                                   id="total_denda" name="total_denda" value="{{ old('total_denda', (int)$pengembalian->total_denda) }}" min="0" required>
                        </div>
                        @error('total_denda')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kondisi_kembali" class="form-label fw-semibold small text-dark">Kondisi Barang Saat Dikembalikan <span class="text-danger">*</span></label>
                        <select class="form-select @error('kondisi_kembali') is-invalid @enderror" id="kondisi_kembali" name="kondisi_kembali" required>
                            <option value="Baik" {{ old('kondisi_kembali', $pengembalian->kondisi_kembali) === 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak Ringan" {{ old('kondisi_kembali', $pengembalian->kondisi_kembali) === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="Rusak Berat" {{ old('kondisi_kembali', $pengembalian->kondisi_kembali) === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                        @error('kondisi_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="catatan" class="form-label fw-semibold small text-dark">Catatan Pemeriksaan</label>
                    <textarea class="form-control @error('catatan') is-invalid @enderror"
                              id="catatan" name="catatan" rows="3">{{ old('catatan', $pengembalian->catatan) }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.pengembalian.index') }}" class="btn-outline-action">Batal</a>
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
