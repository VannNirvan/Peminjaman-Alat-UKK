@extends('layouts.app')

@section('title', 'Katalog Alat Sekolah')

@section('styles')
<style>
    .catalog-banner-box {
        background: linear-gradient(130deg, #EBF3FF 0%, #DBEAFE 52%, #F5F9FF 100%);
        border: 1px solid #BFDBFE;
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.35rem;
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 0.8fr);
        gap: 1.5rem;
        align-items: center;
        box-shadow: var(--shadow-card);
    }

    .catalog-banner-media {
        border-radius: 16px;
        overflow: hidden;
        border: 2px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.12);
    }

    .catalog-banner-media img {
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        display: block;
    }

    .catalog-toolbar-modern {
        background-color: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1rem 1.15rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-card);
    }

    .catalog-layout-2col {
        display: grid;
        grid-template-columns: 272px minmax(0, 1fr);
        gap: 1.5rem;
        align-items: start;
    }

    .cat-sidebar-card {
        background-color: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.2rem;
        box-shadow: var(--shadow-card);
        position: sticky;
        top: 88px;
        min-width: 0;
        overflow: hidden;
    }

    .cat-nav-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        min-width: 0;
        max-width: 100%;
        overflow: hidden;
        padding: 0.52rem 0.72rem;
        border-radius: 10px;
        text-decoration: none;
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--text-secondary);
        border: 1px solid transparent;
        margin-bottom: 0.32rem;
        transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
    }

    .cat-nav-item:hover {
        background-color: #F8FAFC;
        color: var(--text-primary);
    }

    .cat-nav-item.is-active {
        background-color: #EFF6FF;
        border-color: #BFDBFE;
        color: #2563EB;
        font-weight: 800;
    }

    .cat-dot-indicator {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        border: 2px solid #CBD5E1;
        flex-shrink: 0;
    }

    .cat-nav-item.is-active .cat-dot-indicator {
        border-color: #2563EB;
        background-color: #2563EB;
        box-shadow: inset 0 0 0 3px #FFFFFF;
    }

    .cat-count-badge {
        font-family: var(--font-mono);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.12rem 0.5rem;
        border-radius: 999px;
        background-color: #F1F5F9;
        color: var(--text-muted);
        flex-shrink: 0;
    }

    .cat-nav-item.is-active .cat-count-badge {
        background-color: #DBEAFE;
        color: #1E40AF;
    }

    /* Premium SaaS Product Card */
    .saas-product-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: var(--shadow-card);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .saas-product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 38px rgba(37, 99, 235, 0.1);
        border-color: #BFDBFE;
    }

    .saas-product-media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10.5;
        background-color: #F1F5F9;
        overflow: hidden;
        border-bottom: 1px solid var(--border);
        flex-shrink: 0;
    }

    .saas-product-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .saas-product-card:hover .saas-product-media img {
        transform: scale(1.05);
    }

    .avail-pill {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 800;
        color: #FFFFFF;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.14);
    }

    .avail-pill.ready { background-color: #047857; border: 1px solid #10B981; }
    .avail-pill.empty { background-color: #DC2626; }

    .code-overlay-tag {
        position: absolute;
        bottom: 10px;
        left: 10px;
        padding: 0.2rem 0.58rem;
        border-radius: 8px;
        background-color: rgba(15, 23, 42, 0.74);
        backdrop-filter: blur(6px);
        color: #FFFFFF;
        font-family: var(--font-mono);
        font-size: 0.72rem;
        font-weight: 700;
    }

    .room-label {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.76rem;
        font-weight: 700;
        color: #2563EB;
        margin-bottom: 0.3rem;
    }

    .specs-panel {
        background-color: #F8FAFC;
        border: 1px solid #E8EEF7;
        border-radius: 12px;
        padding: 0.7rem 0.85rem;
        font-size: 0.81rem;
    }

    @media (max-width: 991.98px) {
        .catalog-banner-box,
        .catalog-layout-2col {
            grid-template-columns: minmax(0, 1fr);
        }
        .cat-sidebar-card {
            position: static;
        }
    }
</style>
@endsection

@section('content')
@php
    $activeKat = request('id_kategori', '');
    $activeRuang = request('ruangan', '');
    $activeAvail = $ketersediaan ?? request('ketersediaan', '');
@endphp

<!-- Catalog Hero Banner -->
<section class="catalog-banner-box" aria-label="Header Katalog Alat">
    <div>
        <span class="badge-pill-soft badge-role-peminjam mb-2" style="background-color: #FFFFFF;">Katalog Inventaris</span>
        <h2 class="dash-greeting mb-2">Daftar Inventaris Alat Sekolah</h2>
        <p class="dash-subtitle mb-3">
            Temukan peralatan belajar, laboratorium, olahraga, dan kesenian yang tersedia di SMK Telekomunikasi DU. Periksa lokasi ruang, sisa stok unit, dan kondisi fisik sebelum meminjam.
        </p>
        <a href="{{ route('peminjam.pinjam.create') }}" class="btn-primary-action">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
            </svg>
            <span>Formulir Peminjaman Langsung</span>
        </a>
    </div>
    <div class="catalog-banner-media">
        <img src="{{ asset('images/katalog-banner-3d.jpg') }}"
             alt="Ilustrasi 3D peralatan inventaris sekolah"
             width="520"
             height="292">
    </div>
</section>

<!-- Modern Search, Room Filter, Availability Filter & View Mode Toolbar -->
<div class="catalog-toolbar-modern">
    <form action="{{ route('peminjam.alat.index') }}" method="GET" class="row g-2 align-items-center">
        @if ($activeKat !== '')
            <input type="hidden" name="id_kategori" value="{{ $activeKat }}">
        @endif

        <div class="col-lg-4 col-md-6">
            <label for="searchKatalogInternal" class="visually-hidden">Cari nama alat atau kode inventaris</label>
            <input type="search"
                   id="searchKatalogInternal"
                   name="q"
                   class="form-control"
                   placeholder="Cari nama alat, kode, atau kategori..."
                   value="{{ request('q') }}">
        </div>

        <div class="col-lg-3 col-md-6">
            <label for="ruangKatalogInternal" class="visually-hidden">Filter Ruangan</label>
            <select id="ruangKatalogInternal" name="ruangan" class="form-select">
                <option value="">Semua Ruangan</option>
                @foreach ($ruanganList ?? \App\Models\Alat::daftarRuangan() as $r)
                    <option value="{{ $r }}" {{ $activeRuang === $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-2 col-md-5">
            <label for="availKatalogInternal" class="visually-hidden">Filter Ketersediaan</label>
            <select id="availKatalogInternal" name="ketersediaan" class="form-select">
                <option value="">Semua Status</option>
                <option value="tersedia" {{ $activeAvail === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ $activeAvail === 'habis' ? 'selected' : '' }}>Stok Habis</option>
            </select>
        </div>

        <div class="col-lg-3 col-md-7 d-flex align-items-center gap-2">
            <button type="submit" class="btn-primary-action flex-grow-1 justify-content-center">Terapkan</button>
            <a href="{{ route('peminjam.alat.index') }}" class="btn-outline-action">Reset</a>

            <div class="d-inline-flex border rounded-3 bg-light p-1 flex-shrink-0" role="group" aria-label="Mode Tampilan">
                <button type="button" class="btn btn-sm px-2 py-1 rounded-2 bg-primary text-white border-0" id="btnGridView" aria-label="Tampilan Grid" onclick="switchCatalogView('grid')">
                    <svg width="15" height="15" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <rect x="2.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                        <rect x="11.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                        <rect x="2.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                        <rect x="11.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </button>
                <button type="button" class="btn btn-sm px-2 py-1 rounded-2 text-secondary border-0" id="btnTableView" aria-label="Tampilan Tabel" onclick="switchCatalogView('table')">
                    <svg width="15" height="15" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M3 5H17M3 10H17M3 15H17" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- 2-Column Catalog Workspace -->
<div class="catalog-layout-2col">
    <!-- Left Category Sidebar -->
    <aside class="cat-sidebar-card" aria-label="Filter Kategori Alat">
        <h3 class="fw-bold text-dark pb-2 mb-3 border-bottom" style="font-size: 0.95rem;">Filter Kategori</h3>

        <a href="{{ route('peminjam.alat.index', array_filter(['q' => request('q'), 'ruangan' => request('ruangan'), 'ketersediaan' => request('ketersediaan')])) }}"
           class="cat-nav-item {{ $activeKat === '' ? 'is-active' : '' }}">
            <span class="d-inline-flex align-items-center gap-2">
                <span class="cat-dot-indicator" aria-hidden="true"></span>
                <span>Semua Kategori</span>
            </span>
            <span class="cat-count-badge">{{ $totalSemuaAlat ?? $alat->total() }}</span>
        </a>

        @foreach ($kategoriList as $k)
            <a href="{{ route('peminjam.alat.index', array_filter(['id_kategori' => $k->id_kategori, 'q' => request('q'), 'ruangan' => request('ruangan'), 'ketersediaan' => request('ketersediaan')])) }}"
               class="cat-nav-item {{ (string) $activeKat === (string) $k->id_kategori ? 'is-active' : '' }}">
                <span class="d-inline-flex align-items-center gap-2 min-w-0">
                    <span class="cat-dot-indicator" aria-hidden="true"></span>
                    <span class="text-truncate">{{ $k->nama_kategori }}</span>
                </span>
                <span class="cat-count-badge">{{ $k->alat_count ?? 0 }}</span>
            </a>
        @endforeach
    </aside>

    <!-- Right Product Grid / Table -->
    <div>
        <!-- Grid View -->
        <div id="catalogGridView" class="row g-3">
            @forelse ($alat as $item)
                @php
                    $isReady = $item->stok_tersedia > 0;
                    $ruangItem = $item->ruangan;
                @endphp
                <div class="col-sm-6 col-xl-4">
                    <article class="saas-product-card">
                        <div class="saas-product-media">
                            <img src="{{ $item->image_url }}" alt="{{ $item->nama_alat }}" width="420" height="276" loading="lazy">
                            <span class="avail-pill {{ $isReady ? 'ready' : 'empty' }}">
                                {{ $isReady ? 'Tersedia' : 'Stok Habis' }}
                            </span>
                            <span class="code-overlay-tag">{{ $item->kode_alat }}</span>
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="room-label">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 21C16 16.8 18.5 13.4 18.5 9.8C18.5 6.2 15.6 3.5 12 3.5C8.4 3.5 5.5 6.2 5.5 9.8C5.5 13.4 8 16.8 12 21Z" stroke="currentColor" stroke-width="2"/>
                                    <circle cx="12" cy="9.8" r="2.2" stroke="currentColor" stroke-width="2"/>
                                </svg>
                                <span>{{ $ruangItem }}</span>
                            </div>

                            <h4 class="fw-bold text-dark mb-2" style="font-size: 0.98rem; line-height: 1.35;">
                                {{ $item->nama_alat }}
                            </h4>

                            <div class="specs-panel mt-auto mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted fw-semibold">Stok Tersedia</span>
                                    <span class="fw-bold text-dark font-mono">{{ $item->stok_tersedia }} / {{ $item->stok_total }} Unit</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted fw-semibold">Kondisi Barang</span>
                                    <span class="fw-bold" style="{{ $item->kondisi === 'Baik' ? 'color: #065F46;' : 'color: #92400E;' }}">{{ $item->kondisi }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted fw-semibold">Denda Harian</span>
                                    <span class="fw-bold font-mono" style="color: #991B1B;">Rp {{ number_format($item->denda_per_hari, 0, ',', '.') }}/hr</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between gap-2 min-w-0">
                                <span class="badge-pill-soft badge-role-peminjam text-truncate" style="max-width: 52%; font-size: 0.73rem;">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </span>

                                @if ($isReady)
                                    <a href="{{ route('peminjam.pinjam.create', ['id_alat' => $item->id_alat]) }}" class="btn-primary-action py-1.5 px-3 flex-shrink-0" style="min-height: 38px; font-size: 0.82rem;">
                                        <span>Pinjam</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                @else
                                    <button type="button" class="btn btn-sm py-1.5 px-2.5 rounded-3 flex-shrink-0" style="background-color: #F1F5F9; color: #64748B; font-weight: 700; font-size: 0.78rem;" disabled>
                                        Dipinjam
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="workspace-panel empty-state-box">
                        <div class="empty-state-title">Tidak Ada Alat yang Ditemukan</div>
                        <p class="empty-state-desc">Ubah kata kunci pencarian, kategori, ruangan, atau status ketersediaan untuk melihat daftar barang lainnya.</p>
                        <a href="{{ route('peminjam.alat.index') }}" class="btn-primary-action">Reset Semua Filter</a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Table View (Hidden by Default) -->
        <div id="catalogTableView" class="workspace-panel overflow-hidden d-none">
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Alat &amp; Kode</th>
                            <th>Kategori &amp; Ruangan</th>
                            <th>Stok Tersedia</th>
                            <th>Kondisi</th>
                            <th>Denda Harian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alat as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->nama_alat }}" width="50" height="50" class="item-thumb">
                                        <div>
                                            <div class="table-primary-text">{{ $item->nama_alat }}</div>
                                            <div class="font-mono text-primary" style="font-size: 0.76rem; font-weight: 700;">{{ $item->kode_alat }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 0.88rem;">{{ $item->kategori->nama_kategori ?? 'Umum' }}</div>
                                    <div class="table-secondary-text">{{ $item->ruangan }}</div>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark font-mono">{{ $item->stok_tersedia }}</span>
                                    <span class="text-muted small">/ {{ $item->stok_total }} unit</span>
                                </td>
                                <td>
                                    <span class="badge-pill-soft {{ $item->kondisi === 'Baik' ? 'badge-status-disetujui' : 'badge-status-pending' }}">{{ $item->kondisi }}</span>
                                </td>
                                <td>
                                    <span class="font-mono fw-bold" style="color: #991B1B; font-size: 0.85rem;">Rp {{ number_format($item->denda_per_hari, 0, ',', '.') }}/hari</span>
                                </td>
                                <td class="text-end">
                                    @if ($item->stok_tersedia > 0)
                                        <a href="{{ route('peminjam.pinjam.create', ['id_alat' => $item->id_alat]) }}" class="btn-primary-action py-1.5 px-3" style="font-size: 0.82rem; min-height: 36px;">
                                            <span>Pinjam</span>
                                        </a>
                                    @else
                                        <span class="badge-pill-soft badge-status-ditolak">Habis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Tidak ada alat yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($alat->hasPages())
            <div class="mt-4">
                {{ $alat->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchCatalogView(mode) {
        const grid = document.getElementById('catalogGridView');
        const table = document.getElementById('catalogTableView');
        const btnGrid = document.getElementById('btnGridView');
        const btnTable = document.getElementById('btnTableView');

        if (mode === 'table') {
            grid.classList.add('d-none');
            table.classList.remove('d-none');
            btnTable.className = 'btn btn-sm px-2 py-1 rounded-2 bg-primary text-white border-0';
            btnGrid.className = 'btn btn-sm px-2 py-1 rounded-2 text-secondary border-0';
        } else {
            table.classList.add('d-none');
            grid.classList.remove('d-none');
            btnGrid.className = 'btn btn-sm px-2 py-1 rounded-2 bg-primary text-white border-0';
            btnTable.className = 'btn btn-sm px-2 py-1 rounded-2 text-secondary border-0';
        }
    }
</script>
@endsection
