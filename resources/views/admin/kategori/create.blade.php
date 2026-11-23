@extends('layouts.app')

@section('title', 'Tambah Kategori Baru')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.kategori.index') }}" class="btn-outline-action mb-2 py-1 px-2.5">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Daftar Kategori</span>
    </a>
    <h4 class="fw-bold text-dark mb-1">Tambah Kategori Alat Baru</h4>
    <p class="text-secondary small mb-0">Kelompokkan inventaris peralatan ke dalam klasifikasi yang spesifik.</p>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card-custom p-4">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_kategori" class="form-label small fw-semibold text-dark">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" 
                           id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" 
                           placeholder="Contoh: Kamera & Multimedia" required autofocus>
                    @error('nama_kategori')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label small fw-semibold text-dark">Deskripsi Kategori</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                              id="deskripsi" name="deskripsi" rows="3" 
                              placeholder="Keterangan singkat fungsi dan jenis peralatan dalam kategori ini...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('admin.kategori.index') }}" class="btn-outline-action">Batal</a>
                    <button type="submit" class="btn-primary-action">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        <span>Simpan Kategori</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
