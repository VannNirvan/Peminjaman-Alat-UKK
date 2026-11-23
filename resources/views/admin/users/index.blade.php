@extends('layouts.app')

@section('title', 'Hak Akses Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Hak Akses & Data Pengguna</h4>
        <p class="text-secondary small mb-0">Kelola akun Administrator, Petugas Sarpras, serta Siswa dan Guru peminjam alat sekolah.</p>
    </div>
    <div>
        <a href="{{ route('admin.users.create') }}" class="btn-primary-action">
            <i data-lucide="user-plus" style="width: 16px; height: 16px;"></i>
            <span>Tambah Pengguna Baru</span>
        </a>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card-custom p-3 mb-4">
    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari nama lengkap atau username..." value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-4">
            <select name="role" class="form-select">
                <option value="">Semua Peran Pengguna</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>Petugas Sarpras</option>
                <option value="peminjam" {{ request('role') === 'peminjam' ? 'selected' : '' }}>Peminjam (Siswa / Guru)</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Terapkan</button>
            <a href="{{ route('admin.users.index') }}" class="btn-outline-action">Reset</a>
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
                    <th>Profil Pengguna</th>
                    <th>Username</th>
                    <th>Hak Akses</th>
                    <th>Terdaftar Sejak</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $u)
                    @php
                        $uInit = collect(explode(' ', trim($u->nama_lengkap ?? 'U')))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') ?: 'U';
                        $roleLabel = match($u->role) {
                            'admin' => 'Administrator',
                            'petugas' => 'Petugas Sarpras',
                            default => 'Siswa / Guru',
                        };
                    @endphp
                    <tr>
                        <td class="text-muted small">{{ $users->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <div class="user-avatar-sm me-2">{{ $uInit }}</div>
                                <div class="fw-bold text-dark">{{ $u->nama_lengkap }}</div>
                            </div>
                        </td>
                        <td>
                            <span class="font-mono text-secondary small">&#64;{{ $u->username }}</span>
                        </td>
                        <td>
                            <span class="badge-pill-soft badge-role-{{ $u->role }}">
                                <span class="status-dot" style="background-color: currentColor;"></span>
                                {{ $roleLabel }}
                            </span>
                        </td>
                        <td class="text-secondary small">
                            {{ $u->created_at ? $u->created_at->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.users.edit', $u->id_user) }}" class="btn btn-sm btn-light border p-1.5 text-secondary" title="Edit Pengguna">
                                    <i data-lucide="edit-3" style="width: 15px; height: 15px;"></i>
                                </a>
                                @if (Auth::id() != $u->id_user)
                                    <button type="button" class="btn btn-sm btn-light border p-1.5 text-danger" title="Hapus Pengguna" data-bs-toggle="modal" data-bs-target="#delModal{{ $u->id_user }}">
                                        <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                    </button>
                                @endif
                            </div>

                            @if (Auth::id() != $u->id_user)
                                <div class="modal fade" id="delModal{{ $u->id_user }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content text-start border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title fs-6 fw-bold text-danger d-flex align-items-center gap-2">
                                                    <i data-lucide="alert-triangle" style="width: 18px; height: 18px;"></i>
                                                    <span>Konfirmasi Hapus Pengguna</span>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body py-4">
                                                Apakah Anda yakin ingin menghapus akun <strong>{{ $u->nama_lengkap }}</strong> (<code class="font-mono">&#64;{{ $u->username }}</code>)?
                                            </div>
                                            <div class="modal-footer border-top bg-light">
                                                <button type="button" class="btn-outline-action" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('admin.users.destroy', $u->id_user) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger px-3 py-2 rounded-2 fw-semibold">Hapus Permanen</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted small">
                            <i data-lucide="users" class="text-secondary d-block mx-auto mb-2" style="width: 30px; height: 30px;"></i>
                            Tidak ditemukan akun pengguna yang sesuai dengan pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="p-3 border-top bg-white">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
