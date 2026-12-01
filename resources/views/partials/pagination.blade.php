@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Páginas del portafolio">
        @if ($paginator->previousPageUrl())
            <a class="page-direction" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
        @endif
        <div class="page-numbers">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-hidden="true">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" aria-label="Página {{ $page }}">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Página {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>
        @if ($paginator->nextPageUrl())
            <a class="page-direction" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>
        @endif
    </nav>
@endif
