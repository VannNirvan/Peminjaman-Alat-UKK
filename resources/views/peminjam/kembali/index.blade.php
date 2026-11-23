@extends('layouts.app')

@section('title', 'Barang Sedang Dipinjam')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Barang yang Sedang Dipinjam</h4>
        <p class="text-secondary small mb-0">Pantau batas waktu pengembalian alat sekolah dan lakukan konfirmasi pengembalian barang.</p>
    </div>
    <div>
        <a href="{{ route('peminjam.alat.index') }}" class="btn-outline-action">
            <i data-lucide="compass" style="width: 16px; height: 16px;"></i>
            <span>Lihat Katalog Alat</span>
        </a>
    </div>
</div>

@if ($pinjamanAktif->isEmpty())
    <div class="card-custom p-5 text-center text-muted">
        <i data-lucide="check-circle-2" class="text-success mx-auto d-block mb-3" style="width: 44px; height: 44px;"></i>
        <h5 class="fw-bold text-dark mb-1">Tidak Ada Pinjaman Aktif</h5>
        <p class="small text-secondary mb-4">Semua peminjaman alat sekolah Anda telah selesai dikembalikan atau belum ada pengajuan baru yang disetujui.</p>
        <div>
            <a href="{{ route('peminjam.alat.index') }}" class="btn-primary-action">
                <i data-lucide="compass" style="width: 16px; height: 16px;"></i>
                <span>Jelajahi Katalog Alat Sekolah</span>
            </a>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach ($pinjamanAktif as $item)
            @php
                $isTerlambat = ($item->terlambat_hari > 0);
            @endphp
            <div class="col-lg-6">
                <div class="card-custom h-100 d-flex flex-column justify-content-between overflow-hidden">
                    <div>
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light bg-opacity-50">
                            <span class="badge-pill-soft {{ $isTerlambat ? 'badge-status-ditolak' : 'badge-status-disetujui' }}">
                                <span class="status-dot" style="background-color: {{ $isTerlambat ? '#EF4444' : '#10B981' }};"></span>
                                {{ $isTerlambat ? 'Terlambat ' . $item->terlambat_hari . ' Hari' : 'Sedang Dipinjam' }}
                            </span>
                            <span class="font-mono text-muted small fw-semibold">#{{ $item->id_peminjaman }}</span>
                        </div>

                        <div class="p-4">
                            <!-- Visual Item Header with Photo Thumbnail -->
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ $item->alat ? $item->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                     alt="{{ $item->alat->nama_alat ?? 'Alat' }}"
                                     class="item-thumb-lg">
                                <div>
                                    <span class="badge-pill-soft mb-1" style="font-size: 0.7rem;">
                                        {{ $item->alat->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                    <h5 class="fw-bold text-dark mb-0" style="font-size: 1.05rem;">{{ $item->alat->nama_alat ?? 'Alat' }}</h5>
                                    <div class="font-mono text-muted" style="font-size: 0.75rem;">{{ $item->alat->kode_alat ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="row g-2 mb-3 small p-3 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                                <div class="col-6">
                                    <span class="text-secondary d-block">Jumlah Dipinjam</span>
                                    <div class="fw-bold text-dark">{{ $item->jumlah_pinjam }} Unit</div>
                                </div>
                                <div class="col-6">
                                    <span class="text-secondary d-block">Tarif Denda Harian</span>
                                    <div class="fw-semibold text-danger font-mono">Rp {{ number_format($item->alat->denda_per_hari, 0, ',', '.') }}/hari</div>
                                </div>
                                <div class="col-6 mt-2">
                                    <span class="text-secondary d-block">Tanggal Pinjam</span>
                                    <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('d M Y') }}</div>
                                </div>
                                <div class="col-6 mt-2">
                                    <span class="text-secondary d-block">Batas Pengembalian</span>
                                    <div class="fw-bold {{ $isTerlambat ? 'text-danger' : 'text-dark' }}">
                                        {{ \Carbon\Carbon::parse($item->tgl_rencana_kembali)->translatedFormat('d M Y') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Tagihan & Pembayaran Denda Box -->
                            <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                                 style="background-color: {{ $isTerlambat ? '#FEF2F2' : '#ECFDF5' }}; border: 1px solid {{ $isTerlambat ? '#FECACA' : '#A7F3D0' }};">
                                <div>
                                    <div class="fw-bold small {{ $isTerlambat ? 'text-danger' : 'text-success' }} d-flex align-items-center gap-1.5">
                                        <i data-lucide="{{ $isTerlambat ? 'alert-triangle' : 'shield-check' }}" style="width: 16px; height: 16px;"></i>
                                        <span>{{ $isTerlambat ? 'Tagihan Denda Keterlambatan' : 'Bebas Tagihan Denda' }}</span>
                                    </div>
                                    <small class="text-secondary" style="font-size: 0.75rem;">
                                        {{ $isTerlambat ? 'Dihitung otomatis berdasarkan hari keterlambatan' : 'Kembalikan tepat waktu agar tetap bebas denda' }}
                                    </small>
                                </div>
                                <div class="fs-5 fw-bold font-mono {{ $isTerlambat ? 'text-danger' : 'text-success' }}">
                                    Rp {{ number_format($item->estimasi_denda, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 pt-0 d-flex justify-content-end">
                        <button type="button" class="btn-primary-action" data-bs-toggle="modal" data-bs-target="#konfirmasiModal{{ $item->id_peminjaman }}">
                            <i data-lucide="check-circle-2" style="width: 16px; height: 16px;"></i>
                            <span>Konfirmasi Pengembalian Alat</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Konfirmasi Pengembalian -->
            <div class="modal fade" id="konfirmasiModal{{ $item->id_peminjaman }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
                        <form action="{{ route('peminjam.kembali.konfirmasi', $item->id_peminjaman) }}" method="POST">
                            @csrf
                            <div class="modal-header border-bottom">
                                <h5 class="modal-title fs-6 fw-bold text-dark">Konfirmasi Pengembalian Alat</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body py-4">
                                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-3">
                                    <img src="{{ $item->alat ? $item->alat->image_url : \App\Models\Alat::resolveImageUrl('', '') }}"
                                         alt="{{ $item->alat->nama_alat ?? '' }}"
                                         class="item-thumb">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->alat->nama_alat ?? '' }}</div>
                                        <div class="text-secondary small">{{ $item->jumlah_pinjam }} Unit ({{ $item->alat->kode_alat ?? '' }})</div>
                                    </div>
                                </div>
                                <p class="small text-secondary mb-3">
                                    Anda mengonfirmasi siap menyerahkan kembali fisik alat di atas ke Ruang Sarana & Prasarana Sekolah untuk diperiksa oleh petugas.
                                </p>
                                @if ($item->estimasi_denda > 0)
                                    <div class="p-3 rounded-3 small mb-3" style="background-color: #FFFBEB; border: 1px solid #FDE68A; color: #92400E;">
                                        Terdapat tagihan denda keterlambatan sebesar <strong class="font-mono">Rp {{ number_format($item->estimasi_denda, 0, ',', '.') }}</strong> yang diselesaikan saat penyerahan alat.
                                    </div>
                                @endif
                                <div>
                                    <label for="catatan{{ $item->id_peminjaman }}" class="form-label small fw-semibold text-dark">Catatan Kondisi Barang (Opsional)</label>
                                    <textarea class="form-control" id="catatan{{ $item->id_peminjaman }}" name="catatan" rows="2" placeholder="Contoh: Alat lengkap beserta tas dan kabel konektor..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-top bg-light">
                                <button type="button" class="btn-outline-action" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn-primary-action">Kirim Konfirmasi</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
