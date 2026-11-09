@if($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-soga-muted">
            Halaman <span class="font-semibold text-soga-dark">{{ $paginator->currentPage() }}</span> dari {{ $paginator->lastPage() }}
        </p>

        <div class="flex items-center gap-1.5">
            {{-- Previous --}}
            @if($paginator->onFirstPage())
                <span aria-disabled="true" class="rounded-lg border border-soga/10 px-3 py-1.5 text-sm text-soga-muted/50">&larr;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-lg border border-soga/10 bg-parchment px-3 py-1.5 text-sm text-soga hover:border-emas hover:text-emas transition">&larr;</a>
            @endif

            @foreach($elements as $element)
                {{-- "Three dots" separator --}}
                @if(is_string($element))
                    <span class="px-1 text-sm text-soga-muted">{{ $element }}</span>
                @endif

                @if(is_array($element))
                    @foreach($element as $page => $url)
                        @if($page == $paginator->currentPage())
                            <span aria-current="page" class="rounded-lg border border-emas bg-emas px-3 py-1.5 text-sm font-semibold text-soga-dark">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="rounded-lg border border-soga/10 bg-parchment px-3 py-1.5 text-sm text-soga hover:border-emas hover:text-emas transition">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-lg border border-soga/10 bg-parchment px-3 py-1.5 text-sm text-soga hover:border-emas hover:text-emas transition">&rarr;</a>
            @else
                <span aria-disabled="true" class="rounded-lg border border-soga/10 px-3 py-1.5 text-sm text-soga-muted/50">&rarr;</span>
            @endif
        </div>
    </nav>
@endif
