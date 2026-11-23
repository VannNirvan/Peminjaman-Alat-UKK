@extends('layouts.app')

@section('title', 'Input Pengembalian Baru')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.pengembalian.index') }}" class="btn-outline-action mb-2 py-1.5 px-3" style="font-size: 0.78rem;">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Data Pengembalian</span>
    </a>
    <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Catat Pengembalian Alat Sekolah</h4>
    <p class="text-secondary small mb-0">Pilih peminjaman yang sedang berjalan untuk diproses penyelesaian pengembalian dan pemulihan stok otomatis.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom p-4">
            @if ($peminjamanList->isEmpty())
                <div class="p-4 text-center text-muted">
                    <i data-lucide="check-circle-2" class="text-success mb-2 mx-auto d-block" style="width: 32px; height: 32px;"></i>
                    <h6 class="fw-bold text-dark mb-1">Tidak Ada Pinjaman Aktif</h6>
                    <p class="small text-secondary mb-0">Saat ini tidak ada transaksi peminjaman aktif yang menunggu pengembalian barang.</p>
                </div>
            @else
                <form action="{{ route('admin.pengembalian.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="id_peminjaman" class="form-label fw-semibold small text-dark">Pilih Peminjaman Aktif <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_peminjaman') is-invalid @enderror" id="id_peminjaman" name="id_peminjaman" required autofocus>
                            <option value="">-- Pilih Transaksi Peminjaman --</option>
                            @foreach ($peminjamanList as $p)
                                @php
                                    $isLateOpt = now()->startOfDay()->gt(\Carbon\Carbon::parse($p->tgl_rencana_kembali)->startOfDay());
                                @endphp
                                <option value="{{ $p->id_peminjaman }}" {{ old('id_peminjaman', request('id_peminjaman')) == $p->id_peminjaman ? 'selected' : '' }}>
                                    #{{ $p->id_peminjaman }} - {{ $p->user->nama_lengkap ?? 'User' }} : {{ $p->alat->nama_alat ?? 'Alat' }} ({{ $p->jumlah_pinjam }} Unit, Batas: {{ \Carbon\Carbon::parse($p->tgl_rencana_kembali)->format('d/m/Y') }}{{ $isLateOpt ? ' - TERLAMBAT' : '' }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tgl_kembali_aktual" class="form-label fw-semibold small text-dark">Tanggal Dikembalikan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tgl_kembali_aktual') is-invalid @enderror"
                                   id="tgl_kembali_aktual" name="tgl_kembali_aktual" value="{{ old('tgl_kembali_aktual', date('Y-m-d')) }}" required>
                            @error('tgl_kembali_aktual')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="kondisi_kembali" class="form-label fw-semibold small text-dark">Kondisi Barang Saat Dikembalikan <span class="text-danger">*</span></label>
                            <select class="form-select @error('kondisi_kembali') is-invalid @enderror" id="kondisi_kembali" name="kondisi_kembali" required>
                                <option value="Baik" {{ old('kondisi_kembali') === 'Baik' ? 'selected' : '' }}>Baik (Lengkap & Normal)</option>
                                <option value="Rusak Ringan" {{ old('kondisi_kembali') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="Rusak Berat" {{ old('kondisi_kembali') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                            @error('kondisi_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="catatan" class="form-label fw-semibold small text-dark">Catatan Pengembalian</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror"
                                  id="catatan" name="catatan" rows="3"
                                  placeholder="Catat kelengkapan aksesori, pengecekan fungsi alat, atau pembayaran denda...">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.pengembalian.index') }}" class="btn-outline-action">Batal</a>
                        <button type="submit" class="btn-primary-action px-4">
                            <i data-lucide="check-circle-2" style="width: 16px; height: 16px;"></i>
                            <span>Simpan Pengembalian</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
