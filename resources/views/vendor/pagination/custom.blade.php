@if ($paginator->hasPages())
    <div class="d-flex align-center justify-between" style="flex-wrap: wrap; gap: 1rem; width: 100%; margin-top: 1.5rem;">
        <!-- Pagination Info -->
        <div style="font-size: 0.875rem; color: var(--gray-500); font-weight: 500;">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
        </div>

        <!-- Pagination Links -->
        <div class="pagination" style="margin-top: 0;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="disabled" style="cursor: not-allowed;"><i class="fas fa-chevron-left" style="font-size: 0.75rem;"></i></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="fas fa-chevron-left" style="font-size: 0.75rem;"></i></a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="disabled">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="fas fa-chevron-right" style="font-size: 0.75rem;"></i></a>
            @else
                <span class="disabled" style="cursor: not-allowed;"><i class="fas fa-chevron-right" style="font-size: 0.75rem;"></i></span>
            @endif
        </div>
    </div>
@endif
