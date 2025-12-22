@if ($paginator->hasPages())
    <div class="d-flex justify-content-end">
        <div class="btn-group" role="group">
            {{-- Botón Anterior --}}
            @if ($paginator->onFirstPage())
                <button class="btn btn-outline-secondary btn-sm disabled" disabled>
                    &lsaquo; Anterior
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm" style="z-index: 0;">
                    &lsaquo; Anterior
                </a>
            @endif

            {{-- Números de Página --}}
            @foreach ($elements as $element)
                {{-- Separador "..." --}}
                @if (is_string($element))
                    <button class="btn btn-outline-secondary btn-sm disabled" disabled>{{ $element }}</button>
                @endif

                {{-- Array de Enlaces --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <button class="btn btn-primary btn-sm active">{{ $page }}</button>
                        @else
                            <a href="{{ $url }}" class="btn btn-outline-secondary btn-sm" style="z-index: 0;">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botón Siguiente --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline-secondary btn-sm" style="z-index: 0;">
                    Siguiente &rsaquo;
                </a>
            @else
                <button class="btn btn-outline-secondary btn-sm disabled" disabled>
                    Siguiente &rsaquo;
                </button>
            @endif
        </div>
    </div>
@endif