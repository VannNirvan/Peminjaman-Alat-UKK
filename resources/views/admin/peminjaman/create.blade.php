@extends('layouts.app')

@section('title', 'Tambah Transaksi Peminjaman')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.peminjaman.index') }}" class="btn-outline-action mb-2 py-1 px-2.5">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Data Peminjaman</span>
    </a>
    <h4 class="fw-bold text-dark mb-1">Input Transaksi Peminjaman Manual</h4>
    <p class="text-secondary small mb-0">Catat transaksi peminjaman langsung sebagai administrator sistem.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom p-4">
            <form action="{{ route('admin.peminjaman.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="id_user" class="form-label small fw-semibold text-dark">Pilih Peminjam <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_user') is-invalid @enderror" id="id_user" name="id_user" required autofocus>
                            <option value="">-- Pilih Akun Siswa / Peminjam --</option>
                            @foreach ($peminjamList as $user)
                                <option value="{{ $user->id_user }}" {{ old('id_user') == $user->id_user ? 'selected' : '' }}>
                                    {{ $user->nama_lengkap }} (&#64;{{ $user->username }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_user')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_alat" class="form-label small fw-semibold text-dark">Pilih Alat Inventaris <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_alat') is-invalid @enderror" id="id_alat" name="id_alat" required>
                            <option value="">-- Pilih Alat Tersedia --</option>
                            @foreach ($alatList as $alat)
                                <option value="{{ $alat->id_alat }}" {{ old('id_alat') == $alat->id_alat ? 'selected' : '' }}>
                                    {{ $alat->nama_alat }} (Sisa Stok: {{ $alat->stok_tersedia }} unit)
                                </option>
                            @endforeach
                        </select>
                        @error('id_alat')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="jumlah_pinjam" class="form-label small fw-semibold text-dark">Jumlah Pinjam <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah_pinjam') is-invalid @enderror" 
                               id="jumlah_pinjam" name="jumlah_pinjam" value="{{ old('jumlah_pinjam', 1) }}" min="1" required>
                        @error('jumlah_pinjam')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="tgl_pinjam" class="form-label small fw-semibold text-dark">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_pinjam') is-invalid @enderror" 
                               id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                        @error('tgl_pinjam')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="tgl_rencana_kembali" class="form-label small fw-semibold text-dark">Rencana Tanggal Kembali <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_rencana_kembali') is-invalid @enderror" 
                               id="tgl_rencana_kembali" name="tgl_rencana_kembali" value="{{ old('tgl_rencana_kembali', date('Y-m-d', strtotime('+3 days'))) }}" required>
                        @error('tgl_rencana_kembali')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label small fw-semibold text-dark">Status Awal Transaksi <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="Disetujui" {{ old('status', 'Disetujui') === 'Disetujui' ? 'selected' : '' }}>Disetujui Langsung (Potong Stok Otomatis)</option>
                            <option value="Pending" {{ old('status') === 'Pending' ? 'selected' : '' }}>Pending (Menunggu Verifikasi Petugas)</option>
                        </select>
                        @error('status')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="keperluan" class="form-label small fw-semibold text-dark">Keperluan / Keterangan</label>
                        <input type="text" class="form-control @error('keperluan') is-invalid @enderror" 
                               id="keperluan" name="keperluan" value="{{ old('keperluan') }}" 
                               placeholder="Contoh: Praktikum Multimedia UKK Paket 1">
                        @error('keperluan')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn-outline-action">Batal</a>
                    <button type="submit" class="btn-primary-action">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                        <span>Simpan Transaksi Pinjam</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
