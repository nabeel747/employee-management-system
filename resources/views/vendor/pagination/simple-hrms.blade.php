
@if ($paginator->hasPages())
    <nav class="hrms-pagination" role="navigation" aria-label="Pagination">

        {{-- Previous Page --}}
        @if ($paginator->onFirstPage())
            <span class="pagination-disabled">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">
                Previous
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)

            @if (is_string($element))
                <span class="pagination-dots">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination-active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif

        @endforeach

        {{-- Next Page --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">
                Next
            </a>
        @else
            <span class="pagination-disabled">Next</span>
        @endif

    </nav>
@endif
