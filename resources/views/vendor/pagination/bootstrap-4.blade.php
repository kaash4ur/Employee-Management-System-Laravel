@if ($paginator->hasPages())
    <nav class="d-flex justify-content-between align-items-center mt-3">

        <div>
            <small class="text-muted">
                Showing
                <strong>{{ $paginator->firstItem() }}</strong>
                to
                <strong>{{ $paginator->lastItem() }}</strong>
                of
                <strong>{{ $paginator->total() }}</strong>
                results
            </small>
        </div>

        <ul class="pagination pagination-sm m-0">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">&laquo; Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}">
                        &laquo; Previous
                    </a>
                </li>
            @endif

            {{-- Pages --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())

                            <li class="page-item active">
                                <span class="page-link">
                                    {{ $page }}
                                </span>
                            </li>

                        @else

                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">
                                    {{ $page }}
                                </a>
                            </li>

                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}">
                        Next &raquo;
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">
                        Next &raquo;
                    </span>
                </li>
            @endif

        </ul>

    </nav>
@endif