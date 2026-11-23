@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn-outline-action mb-2 py-1 px-2.5">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Daftar Pengguna</span>
    </a>
    <h4 class="fw-bold text-dark mb-1">Tambah Pengguna Baru</h4>
    <p class="text-secondary small mb-0">Daftarkan akun pengguna baru ke dalam sistem dan tentukan hak aksesnya.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom p-4">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label small fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                           id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" 
                           placeholder="Contoh: Muhammad Rizky Pratama" required autofocus>
                    @error('nama_lengkap')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label small fw-semibold text-dark">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" 
                               id="username" name="username" value="{{ old('username') }}" 
                               placeholder="Contoh: rizky_pratama" required>
                        <small class="text-muted" style="font-size: 0.75rem;">Hanya huruf kecil, angka, atau tanda strip/garis bawah.</small>
                        @error('username')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="role" class="form-label small fw-semibold text-dark">Hak Akses (Role) <span class="text-danger">*</span></label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                            <option value="">-- Pilih Peran Pengguna --</option>
                            <option value="peminjam" {{ old('role') === 'peminjam' ? 'selected' : '' }}>Peminjam (Siswa/Guru)</option>
                            <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas Sarpras</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator Sistem</option>
                        </select>
                        @error('role')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold text-dark">Kata Sandi Awal <span class="text-danger">*</span></label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" placeholder="Minimal 6 karakter" required>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn-outline-action">Batal</a>
                    <button type="submit" class="btn-primary-action">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        <span>Simpan Pengguna</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
