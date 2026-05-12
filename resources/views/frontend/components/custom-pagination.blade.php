@if ($paginator->hasPages())
    <nav>
        <ul class="pagination justify-content-center custom-pagination">

            {{-- First --}}
            @if ($paginator->onFirstPage())
                <li class="page-item first-last disabled"><span class="page-link">« First</span></li>
            @else
                <li class="page-item first-last">
                    <a class="page-link" href="{{ $paginator->url(1) }}">« First</a>
                </li>
            @endif

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled"><span class="page-link">‹</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}">‹</a>
                </li>
            @endif


            {{-- 🔥 Sliding Window Logic --}}
            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();

                // show only 4 pages at a time
                $start = max(1, $current - 1);
                $end = min($last, $start + 3);

                // adjust when near end
                if ($end - $start < 3) {
                    $start = max(1, $end - 3);
                }
            @endphp


            {{-- First Page + dots --}}
            @if ($start > 1)
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url(1) }}">1</a>
                </li>

                @if ($start > 2)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
            @endif


            {{-- Main Pages (max 4) --}}
            @for ($i = $start; $i <= $end; $i++)
                <li class="page-item {{ $i == $current ? 'active' : '' }}">
                    <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
                </li>
            @endfor


            {{-- Last Page + dots --}}
            @if ($end < $last)
                @if ($end < $last - 1)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif

                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($last) }}">{{ $last }}</a>
                </li>
            @endif


            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}">›</a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">›</span></li>
            @endif

            {{-- Last --}}
            @if ($paginator->hasMorePages())
                <li class="page-item first-last">
                    <a class="page-link" href="{{ $paginator->url($last) }}">Last »</a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">Last »</span></li>
            @endif

        </ul>
    </nav>
@endif