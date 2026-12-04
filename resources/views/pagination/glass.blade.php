{{-- Paginación con estilo glass: $transactions->links('pagination.glass') --}}
@if ($paginator->hasPages())
    @php $base = 'grid size-9 place-items-center rounded-lg text-sm transition'; @endphp
    <div class="mt-6 flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-sm text-white/50">Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }}</p>
        <nav class="glass-card flex items-center gap-1 rounded-xl p-1" aria-label="Paginación">
            @if ($paginator->onFirstPage())
                <span aria-hidden="true" class="{{ $base }} text-white/20"><x-icon name="chevron-left" :size="16" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Anterior" class="{{ $base }} text-white/70 hover:bg-white/10"><x-icon name="chevron-left" :size="16" /></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="{{ $base }} text-white/30">…</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="{{ $base }} on-accent bg-orange-500 font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="{{ $base }} text-white/70 hover:bg-white/10">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Siguiente" class="{{ $base }} text-white/70 hover:bg-white/10"><x-icon name="chevron-right" :size="16" /></a>
            @else
                <span aria-hidden="true" class="{{ $base }} text-white/20"><x-icon name="chevron-right" :size="16" /></span>
            @endif
        </nav>
    </div>
@endif
