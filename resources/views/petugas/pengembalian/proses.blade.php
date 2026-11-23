@extends('layouts.app')

@section('title', 'Proses Pengembalian Alat')

@section('content')
<div class="mb-4">
    <a href="{{ route('petugas.pengembalian.index') }}" class="btn-outline-action mb-2 py-1.5 px-3" style="font-size: 0.78rem;">
        <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i>
        <span>Kembali ke Daftar Pengembalian</span>
    </a>
    <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Verifikasi Pengembalian Alat Sekolah</h4>
    <p class="text-secondary small mb-0">Periksa kondisi fisik barang yang dikembalikan dan selesaikan pencatatan pengembalian beserta tagihan denda.</p>
</div>

<div class="row g-4">
    <!-- Left Column: Visual Loan Details & Fine Summary -->
    <div class="col-lg-5">
        <div class="card-custom h-100 overflow-hidden d-flex flex-column">
            <div class="card-header-clean d-flex align-items-center gap-2">
                <i data-lucide="info" class="text-primary" style="width: 18px; height: 18px;"></i>
                <span>Detail Informasi Peminjaman</span>
            </div>

            <div style="aspect-ratio: 16 / 9; background-color: #F1F5F9; overflow: hidden;">
                <img src="{{ $peminjaman->alat ? $peminjaman->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                     alt="{{ $peminjaman->alat->nama_alat ?? 'Alat' }}"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="mb-3">
                    <span class="badge-pill-soft mb-1" style="font-size: 0.72rem;">
                        {{ $peminjaman->alat->kategori->nama_kategori ?? 'Alat Sekolah' }}
                    </span>
                    <h5 class="fw-bold text-dark mb-1">{{ $peminjaman->alat->nama_alat ?? '-' }}</h5>
                    <div class="small text-muted font-mono">
                        {{ $peminjaman->alat->kode_alat ?? '-' }} &bull; Dipinjam: <strong class="text-primary">{{ $peminjaman->jumlah_pinjam }} Unit</strong>
                    </div>
                </div>

                <div class="p-3 rounded-3 mb-3 small" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-secondary">Nama Peminjam</span>
                        <span class="fw-bold text-dark">{{ $peminjaman->user->nama_lengkap ?? '-' }} (&#64;{{ $peminjaman->user->username ?? '-' }})</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-secondary">Tanggal Pinjam</span>
                        <span class="fw-medium text-dark">{{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-secondary">Batas Pengembalian</span>
                        <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between pt-1">
                        <span class="text-secondary">Tarif Denda Harian</span>
                        <span class="fw-semibold text-danger font-mono">Rp {{ number_format($peminjaman->alat->denda_per_hari, 0, ',', '.') }}/hari/unit</span>
                    </div>
                </div>

                <!-- Tagihan & Pembayaran Denda Box -->
                <div class="p-3 rounded-3 mt-auto" style="background-color: {{ $estimasiDenda > 0 ? '#FEF2F2' : '#ECFDF5' }}; border: 1px solid {{ $estimasiDenda > 0 ? '#FECACA' : '#A7F3D0' }};">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-dark">Keterlambatan Pengembalian</span>
                        <span class="badge-pill-soft {{ $estimasiTerlambat > 0 ? 'badge-status-ditolak' : 'badge-status-disetujui' }}">
                            {{ $estimasiTerlambat }} Hari
                        </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="small fw-bold text-dark">Tagihan & Pembayaran Denda</span>
                        <span class="fw-bold fs-5 font-mono {{ $estimasiDenda > 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($estimasiDenda, 0, ',', '.') }}
                        </span>
                    </div>
                    @if ($estimasiDenda > 0)
                        <div class="small text-secondary mt-2 border-top pt-2" style="font-size: 0.76rem;">
                            Rincian: {{ $estimasiTerlambat }} hari &times; Rp {{ number_format($peminjaman->alat->denda_per_hari, 0, ',', '.') }} &times; {{ $peminjaman->jumlah_pinjam }} unit
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Return Verification Form -->
    <div class="col-lg-7">
        <div class="card-custom p-4">
            <h6 class="fw-bold text-dark border-bottom pb-3 mb-3 d-flex align-items-center gap-2">
                <i data-lucide="clipboard-check" class="text-success" style="width: 18px; height: 18px;"></i>
                <span>Formulir Pemeriksaan Pengembalian Barang</span>
            </h6>

            <form action="{{ route('petugas.pengembalian.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_peminjaman" value="{{ $peminjaman->id_peminjaman }}">

                <div class="mb-3">
                    <label for="tgl_kembali_aktual" class="form-label fw-semibold small text-dark">Tanggal Dikembalikan <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tgl_kembali_aktual') is-invalid @enderror"
                           id="tgl_kembali_aktual" name="tgl_kembali_aktual" value="{{ old('tgl_kembali_aktual', $tglHariIni) }}" required>
                    <div class="form-text small text-muted">Tanggal fisik alat diterima kembali di ruang sarpras sekolah.</div>
                    @error('tgl_kembali_aktual')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kondisi_kembali" class="form-label fw-semibold small text-dark">Kondisi Fisik Alat Saat Dikembalikan <span class="text-danger">*</span></label>
                    <select class="form-select @error('kondisi_kembali') is-invalid @enderror" id="kondisi_kembali" name="kondisi_kembali" required>
                        <option value="Baik" {{ old('kondisi_kembali') === 'Baik' ? 'selected' : '' }}>Baik (Lengkap, berfungsi normal tanpa kerusakan)</option>
                        <option value="Rusak Ringan" {{ old('kondisi_kembali') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan (Perlu perawatan ringan / aksesori aus)</option>
                        <option value="Rusak Berat" {{ old('kondisi_kembali') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat (Tidak berfungsi / memerlukan perbaikan)</option>
                    </select>
                    @error('kondisi_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="catatan" class="form-label fw-semibold small text-dark">Catatan Pemeriksaan Petugas</label>
                    <textarea class="form-control @error('catatan') is-invalid @enderror"
                              id="catatan" name="catatan" rows="3"
                              placeholder="Catat kelengkapan kabel, tas penyimpanan, atau bukti penyelesaian denda keterlambatan...">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="p-3 rounded-3 mb-4 small d-flex align-items-start gap-2.5" style="background-color: #EFF6FF; border: 1px solid #DBEAFE; color: #1E40AF;">
                    <i data-lucide="shield-check" class="flex-shrink-0 mt-0.5" style="width: 17px; height: 17px;"></i>
                    <div>
                        <strong>Update Stok Otomatis:</strong> Setelah pengembalian dikonfirmasi, jumlah stok alat yang tersedia di katalog akan langsung bertambah secara otomatis dan riwayat transaksi ditandai selesai.
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('petugas.pengembalian.index') }}" class="btn-outline-action">Batal</a>
                    <button type="submit" class="btn-primary-action px-4">
                        <i data-lucide="check-circle-2" style="width: 16px; height: 16px;"></i>
                        <span>Selesaikan Pengembalian</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
