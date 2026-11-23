@extends('layouts.app')

@section('title', 'Tambah Alat Baru')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.alat.index') }}" class="btn-outline-action mb-2 py-1.5 px-3" style="font-size: 0.78rem;">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Inventaris Alat</span>
    </a>
    <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Tambah Alat Sekolah Baru</h4>
    <p class="text-secondary small mb-0">Daftarkan perlengkapan kelas, olahraga, laboratorium, atau kesenian baru ke katalog inventaris sekolah.</p>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-custom p-4">
            <form action="{{ route('admin.alat.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kode_alat" class="form-label small fw-semibold text-dark">Kode Alat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control font-mono @error('kode_alat') is-invalid @enderror"
                               id="kode_alat" name="kode_alat" value="{{ old('kode_alat') }}"
                               placeholder="Contoh: ALT-SKL-015" required autofocus>
                        @error('kode_alat')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="id_kategori" class="form-label small fw-semibold text-dark">Kategori Alat <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_kategori') is-invalid @enderror" id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori Alat Sekolah --</option>
                            @foreach ($kategoriList as $k)
                                <option value="{{ $k->id_kategori }}" {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nama_alat" class="form-label small fw-semibold text-dark">Nama Alat Sekolah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_alat') is-invalid @enderror"
                           id="nama_alat" name="nama_alat" value="{{ old('nama_alat') }}"
                           placeholder="Contoh: Proyektor LCD Epson EB-X51 Ruang Kelas" required>
                    @error('nama_alat')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="stok_total" class="form-label small fw-semibold text-dark">Stok Total <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stok_total') is-invalid @enderror"
                               id="stok_total" name="stok_total" value="{{ old('stok_total', 1) }}" min="1" required>
                        @error('stok_total')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="stok_tersedia" class="form-label small fw-semibold text-dark">Stok Tersedia <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stok_tersedia') is-invalid @enderror"
                               id="stok_tersedia" name="stok_tersedia" value="{{ old('stok_tersedia', 1) }}" min="0" required>
                        <small class="text-muted" style="font-size: 0.74rem;">Stok tersedia tidak boleh melebihi stok total.</small>
                        @error('stok_tersedia')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="denda_per_hari" class="form-label small fw-semibold text-dark">Tarif Denda Keterlambatan / Hari <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">Rp</span>
                            <input type="number" step="500" class="form-control border-start-0 ps-1 font-mono @error('denda_per_hari') is-invalid @enderror"
                                   id="denda_per_hari" name="denda_per_hari" value="{{ old('denda_per_hari', 10000) }}" min="0" required>
                        </div>
                        @error('denda_per_hari')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kondisi" class="form-label small fw-semibold text-dark">Kondisi Fisik Alat <span class="text-danger">*</span></label>
                        <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required>
                            <option value="Baik" {{ old('kondisi') === 'Baik' ? 'selected' : '' }}>Baik (Siap Pakai)</option>
                            <option value="Rusak Ringan" {{ old('kondisi') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="Rusak Berat" {{ old('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                        @error('kondisi')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('admin.alat.index') }}" class="btn-outline-action">Batal</a>
                    <button type="submit" class="btn-primary-action px-4">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        <span>Simpan Alat</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-custom p-4">
            <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                <i data-lucide="image" class="text-primary" style="width: 17px; height: 17px;"></i>
                <span>Visual Otomatis Katalog</span>
            </h6>
            <p class="small text-secondary mb-3">
                Sistem secara otomatis menampilkan foto visual yang relevan berdasarkan nama dan kategori alat sekolah yang Anda masukkan.
            </p>
            <div class="rounded-3 overflow-hidden border mb-2" style="aspect-ratio: 4/3; background: #F1F5F9;">
                <img src="{{ asset('images/alat/proyektor.jpg') }}"
                     alt="Ilustrasi Alat Sekolah"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="small text-muted">
                Gunakan kode unik seperti <code class="font-mono">ALT-SKL-015</code> agar mudah dicari oleh siswa dan guru.
            </div>
        </div>
    </div>
</div>
@endsection
