@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Alat')

@section('content')
<div class="mb-4">
    <a href="{{ route('peminjam.pinjam.index') }}" class="btn-outline-action mb-2 py-1.5 px-3" style="font-size: 0.78rem;">
        <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i>
        <span>Kembali ke Riwayat Peminjaman</span>
    </a>
    <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Formulir Pengajuan Peminjaman Alat</h4>
    <p class="text-secondary small mb-0">Pilih alat sekolah yang ingin dipinjam, tentukan jadwal peminjaman, dan tuliskan keperluan kegiatan Anda.</p>
</div>

<div class="row g-4">
    <!-- Left Column: Borrowing Form -->
    <div class="col-lg-7">
        <div class="card-custom p-4">
            <form action="{{ route('peminjam.pinjam.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="id_alat" class="form-label fw-semibold small text-dark">Pilih Alat Sekolah <span class="text-danger">*</span></label>
                    <select class="form-select @error('id_alat') is-invalid @enderror" id="id_alat" name="id_alat" required autofocus onchange="updatePreviewCard()">
                        <option value="">-- Pilih Alat yang Tersedia --</option>
                        @foreach ($alatList as $a)
                            @php
                                $selected = (old('id_alat') == $a->id_alat || (isset($alatTerpilih) && $alatTerpilih->id_alat == $a->id_alat));
                            @endphp
                            <option value="{{ $a->id_alat }}"
                                    data-nama="{{ $a->nama_alat }}"
                                    data-kode="{{ $a->kode_alat }}"
                                    data-kategori="{{ $a->kategori->nama_kategori ?? 'Alat Sekolah' }}"
                                    data-ruangan="{{ $a->ruangan }}"
                                    data-stok="{{ $a->stok_tersedia }}"
                                    data-kondisi="{{ $a->kondisi }}"
                                    data-denda="Rp {{ number_format($a->denda_per_hari, 0, ',', '.') }}"
                                    data-image="{{ $a->image_url }}"
                                    {{ $selected ? 'selected' : '' }}>
                                {{ $a->nama_alat }} (Tersedia: {{ $a->stok_tersedia }} Unit, Denda: Rp {{ number_format($a->denda_per_hari, 0, ',', '.') }}/hari)
                            </option>
                        @endforeach
                    </select>
                    @error('id_alat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="jumlah_pinjam" class="form-label fw-semibold small text-dark">Jumlah Unit <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                               id="jumlah_pinjam" name="jumlah_pinjam" value="{{ old('jumlah_pinjam', 1) }}" min="1" required>
                        <div class="form-text small text-muted" id="maxStokHint">Maksimal sesuai stok tersedia.</div>
                        @error('jumlah_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tgl_pinjam" class="form-label fw-semibold small text-dark">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_pinjam') is-invalid @enderror"
                               id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                        @error('tgl_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tgl_rencana_kembali" class="form-label fw-semibold small text-dark">Rencana Kembali <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_rencana_kembali') is-invalid @enderror"
                               id="tgl_rencana_kembali" name="tgl_rencana_kembali" value="{{ old('tgl_rencana_kembali', date('Y-m-d', strtotime('+3 days'))) }}" required>
                        @error('tgl_rencana_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keperluan" class="form-label fw-semibold small text-dark">Keperluan Kegiatan / Kelas <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('keperluan') is-invalid @enderror"
                              id="keperluan" name="keperluan" rows="3"
                              placeholder="Contoh: Digunakan untuk presentasi mata pelajaran Biologi di Kelas XI IPA 2..." required>{{ old('keperluan') }}</textarea>
                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="p-3 rounded-3 mb-4 small d-flex align-items-start gap-2.5" style="background-color: #EFF6FF; border: 1px solid #DBEAFE; color: #1E40AF;">
                    <i data-lucide="info" class="flex-shrink-0 mt-0.5" style="width: 17px; height: 17px;"></i>
                    <div>
                        <strong>Informasi Peminjaman:</strong> Permohonan akan diteruskan ke Petugas Sarpras untuk disetujui. Pastikan mengembalikan alat tepat waktu sesuai jadwal agar terhindar dari denda keterlambatan.
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('peminjam.pinjam.index') }}" class="btn-outline-action">Batal</a>
                    <button type="submit" class="btn-primary-action px-4">
                        <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                        <span>Kirim Pengajuan Peminjaman</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Interactive Visual Equipment Preview Card -->
    <div class="col-lg-5">
        <div class="card-custom overflow-hidden sticky-top" style="top: 85px;">
            <div class="card-header-clean d-flex align-items-center justify-content-between">
                <span class="d-flex align-items-center gap-2">
                    <i data-lucide="eye" class="text-primary" style="width: 17px; height: 17px;"></i>
                    <span>Pratinjau Alat yang Dipilih</span>
                </span>
                <span class="badge-pill-soft badge-status-disetujui" id="previewBadge">
                    <span class="status-dot" style="background-color: #10B981;"></span>
                    Siap Pinjam
                </span>
            </div>

            <div style="aspect-ratio: 16 / 10; background-color: #F1F5F9; overflow: hidden; position: relative;">
                <img id="previewImage"
                     src="{{ asset('images/alat/proyektor.jpg') }}"
                     alt="Preview Alat"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div class="p-4">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="badge-pill-soft" id="previewKategori">Pilih Alat di Formulir</span>
                    <span class="font-mono text-muted small" id="previewKode">ALT-SKL-000</span>
                </div>
                <h5 class="fw-bold text-dark mb-3 mt-2" id="previewNama">Belum Ada Alat Dipilih</h5>

                <div class="p-3 rounded-3 small" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="d-flex justify-content-between py-1.5 border-bottom">
                        <span class="text-secondary">Stok Tersedia Saat Ini</span>
                        <span class="fw-bold text-dark" id="previewStok">- Unit</span>
                    </div>
                    <div class="d-flex justify-content-between py-1.5 border-bottom">
                        <span class="text-secondary">Kondisi Fisik Barang</span>
                        <span class="fw-semibold text-success" id="previewKondisi">Baik</span>
                    </div>
                    <div class="d-flex justify-content-between pt-1.5">
                        <span class="text-secondary">Tarif Denda Keterlambatan</span>
                        <span class="fw-bold text-danger font-mono" id="previewDenda">Rp 0 / hari</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updatePreviewCard() {
        const select = document.getElementById('id_alat');
        if (!select) return;
        const opt = select.options[select.selectedIndex];

        if (!opt || !opt.value) {
            document.getElementById('previewNama').textContent = 'Silakan Pilih Alat di Samping';
            document.getElementById('previewKode').textContent = 'ALT-SKL-000';
            document.getElementById('previewKategori').textContent = 'Katalog Sekolah';
            document.getElementById('previewStok').textContent = '- Unit';
            document.getElementById('previewKondisi').textContent = '-';
            document.getElementById('previewDenda').textContent = 'Rp 0 / hari';
            return;
        }

        document.getElementById('previewNama').textContent = opt.getAttribute('data-nama');
        document.getElementById('previewKode').textContent = opt.getAttribute('data-kode');
        document.getElementById('previewKategori').textContent = opt.getAttribute('data-kategori');
        document.getElementById('previewStok').textContent = opt.getAttribute('data-stok') + ' Unit';
        document.getElementById('previewKondisi').textContent = opt.getAttribute('data-kondisi');
        document.getElementById('previewDenda').textContent = opt.getAttribute('data-denda') + ' / hari';
        document.getElementById('previewImage').src = opt.getAttribute('data-image');

        const qtyInput = document.getElementById('jumlah_pinjam');
        if (qtyInput) {
            qtyInput.max = opt.getAttribute('data-stok');
        }
        const hint = document.getElementById('maxStokHint');
        if (hint) {
            hint.textContent = 'Maksimal ' + opt.getAttribute('data-stok') + ' unit tersedia.';
        }
    }

    document.addEventListener('DOMContentLoaded', updatePreviewCard);
</script>
@endsection
