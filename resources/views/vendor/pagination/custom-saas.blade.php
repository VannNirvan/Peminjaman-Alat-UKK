@if ($paginator->hasPages())
    <nav class="saas-pagination" role="navigation" aria-label="Navigasi Halaman Tabel">
        <div class="saas-page-summary">
            @if (method_exists($paginator, 'total'))
                Menampilkan <strong>{{ $paginator->firstItem() ?? 0 }}</strong> sampai <strong>{{ $paginator->lastItem() ?? 0 }}</strong> dari <strong>{{ $paginator->total() }}</strong> data
            @else
                Halaman <strong>{{ $paginator->currentPage() }}</strong>
            @endif
        </div>

        <ul class="saas-page-list">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li class="saas-page-item is-disabled" aria-disabled="true">
                    <span class="saas-page-link">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M12.5 15L7.5 10L12.5 5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Sebelumnya</span>
                    </span>
                </li>
            @else
                <li class="saas-page-item">
                    <a class="saas-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M12.5 15L7.5 10L12.5 5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Sebelumnya</span>
                    </a>
                </li>
            @endif

            {{-- Nomor Halaman --}}
            @if (isset($elements) && is_array($elements))
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="saas-page-item is-disabled" aria-disabled="true">
                            <span class="saas-page-link">{{ $element }}</span>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="saas-page-item is-active" aria-current="page">
                                    <span class="saas-page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="saas-page-item">
                                    <a class="saas-page-link" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endif

            {{-- Tombol Selanjutnya --}}
            @if ($paginator->hasMorePages())
                <li class="saas-page-item">
                    <a class="saas-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman selanjutnya">
                        <span>Selanjutnya</span>
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </li>
            @else
                <li class="saas-page-item is-disabled" aria-disabled="true">
                    <span class="saas-page-link">
                        <span>Selanjutnya</span>
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
